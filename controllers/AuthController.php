<?php
/**
 * Contrôleur d'authentification
 * Login + 2FA par email, inscription, mot de passe oublié.
 */

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/RateLimiter.php';
require_once __DIR__ . '/../models/AuditLog.php';

class AuthController {
    private const TWO_FACTOR_TTL = 600;      // 10 minutes
    private const TWO_FACTOR_MAX_TRIES = 5;
    private const RESET_TTL = 1800;          // 30 minutes

    private $db;
    private $userModel;
    private $patientModel;
    private $medecinModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->userModel = new User($this->db);
        $this->patientModel = new Patient($this->db);
        $this->medecinModel = new Medecin($this->db);
    }

    private function audit($userId, string $event, array $payload = []): void {
        try {
            (new AuditLog($this->db))->log($userId, $event, 'user', $userId, $payload);
        } catch (Throwable $e) {
            error_log('Audit log failed: ' . $e->getMessage());
        }
    }

    private static function dashboardFor(?string $role): string {
        switch ($role) {
            case 'admin':   return '/dashboard/admin';
            case 'medecin': return '/dashboard/medecin';
            case 'patient': return '/dashboard/patient';
            default:        return '/';
        }
    }

    // ------------------------------------------------------------------
    // Login + 2FA
    // ------------------------------------------------------------------

    /** GET /login */
    public function loginPage() {
        if (isLoggedIn()) {
            redirect(self::dashboardFor(getUserRole()));
        }
        view('auth/login');
    }

    /** POST /login */
    public function login() {
        $ip = RateLimiter::clientIp();
        if (!RateLimiter::attempt('login_ip_' . $ip, 20, 900)) {
            return view('auth/login', ['error' => 'Trop de tentatives. Veuillez réessayer dans quelques minutes.']);
        }
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return view('auth/login', ['error' => 'Session expirée ou invalide. Veuillez réessayer.']);
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            return view('auth/login', ['error' => 'Veuillez remplir tous les champs.']);
        }
        if (!RateLimiter::attempt('login_email_' . $email, 5, 900)) {
            return view('auth/login', ['error' => 'Trop de tentatives pour ce compte. Réessayez dans 15 minutes.']);
        }

        $user = $this->userModel->getUserByEmail($email);
        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            $this->audit(null, 'login_failed', ['email' => $email]);
            return view('auth/login', ['error' => 'Email ou mot de passe incorrect.']);
        }

        if ($user['statut'] !== 'actif') {
            $msg = $user['statut'] === 'en_attente'
                ? 'Votre compte est en attente de validation par un administrateur.'
                : 'Votre compte est désactivé.';
            return view('auth/login', ['error' => $msg]);
        }

        RateLimiter::clear('login_email_' . $email);

        // 2FA: random code, only its hash is stored
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->userModel->update($user['id'], [
            'two_factor_code' => hash('sha256', $code),
            'two_factor_expires_at' => date('Y-m-d H:i:s', time() + self::TWO_FACTOR_TTL),
            'two_factor_attempts' => 0,
        ]);

        if (!sendMail($user['email'], 'Votre code de connexion', "Code de vérification : $code (valable 10 minutes)")) {
            return view('auth/login', ['error' => "Impossible d'envoyer le code de vérification. Réessayez dans quelques minutes."]);
        }
        $this->audit($user['id'], 'login_2fa_sent', ['method' => 'email']);

        session_regenerate_id(true);
        $_SESSION['2fa_user_id'] = (int) $user['id'];
        redirect('/verify-2fa');
    }

    /** GET /verify-2fa */
    public function verify2FAPage() {
        if (!isset($_SESSION['2fa_user_id'])) {
            redirect('/login');
        }
        view('auth/verify_2fa');
    }

    /** POST /verify-2fa */
    public function verify2FA() {
        if (!isset($_SESSION['2fa_user_id'])) {
            redirect('/login');
        }
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return view('auth/verify_2fa', ['error' => 'Session expirée ou invalide. Veuillez réessayer.']);
        }

        $userId = (int) $_SESSION['2fa_user_id'];
        $user = $this->userModel->getUserById($userId);
        $code = preg_replace('/\D/', '', $_POST['code'] ?? '');

        $expired = !$user
            || empty($user['two_factor_code'])
            || strtotime((string) $user['two_factor_expires_at']) < time()
            || (int) ($user['two_factor_attempts'] ?? 0) >= self::TWO_FACTOR_MAX_TRIES;

        if ($expired) {
            if ($user) {
                $this->userModel->update($userId, ['two_factor_code' => null, 'two_factor_expires_at' => null]);
            }
            unset($_SESSION['2fa_user_id']);
            setFlash('danger', 'Code expiré ou trop de tentatives. Veuillez vous reconnecter.');
            redirect('/login');
        }

        if (!hash_equals($user['two_factor_code'], hash('sha256', $code))) {
            $this->userModel->update($userId, ['two_factor_attempts' => (int) ($user['two_factor_attempts'] ?? 0) + 1]);
            $this->audit($userId, 'login_2fa_failed');
            return view('auth/verify_2fa', ['error' => 'Code invalide.']);
        }

        $this->userModel->update($userId, [
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'two_factor_attempts' => 0,
        ]);

        loginUser($user);
        $this->audit($userId, 'login_success');
        redirect(self::dashboardFor($user['role']));
    }

    // ------------------------------------------------------------------
    // Password reset
    // ------------------------------------------------------------------

    /** GET /forgot-password */
    public function forgotPasswordPage() {
        view('auth/forgot_password');
    }

    /** POST /forgot-password */
    public function forgotPassword() {
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return view('auth/forgot_password', ['success' => false, 'message' => 'Session expirée ou invalide. Veuillez réessayer.']);
        }
        if (!RateLimiter::attempt('forgot_ip_' . RateLimiter::clientIp(), 5, 900)) {
            return view('auth/forgot_password', ['success' => false, 'message' => 'Trop de demandes. Réessayez plus tard.']);
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!isValidEmail($email)) {
            return view('auth/forgot_password', ['success' => false, 'message' => 'Veuillez entrer une adresse email valide.']);
        }

        $user = $this->userModel->getUserByEmail($email);
        if ($user && $user['statut'] === 'actif' && RateLimiter::attempt('forgot_email_' . $email, 3, 3600)) {
            $token = bin2hex(random_bytes(32));

            $this->db->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$user['id']]);
            $this->db->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)")
                ->execute([$user['id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + self::RESET_TTL)]);

            $appUrl = rtrim($_ENV['APP_URL'] ?? getenv('APP_URL') ?: '', '/');
            $link = ($appUrl !== '' ? $appUrl : '') . ($appUrl !== '' ? '/reset-password' : url('/reset-password')) . '?token=' . $token;

            sendMail($user['email'], 'Réinitialisation de votre mot de passe', "Lien (valable 30 minutes) : $link");
            $this->audit($user['id'], 'password_reset_requested');
        }

        // Same answer whether the account exists or not
        return view('auth/forgot_password', [
            'success' => true,
            'message' => 'Si un compte existe avec cet email, vous recevrez les instructions de réinitialisation.',
        ]);
    }

    /** GET /reset-password?token=... */
    public function resetPasswordPage() {
        $token = (string) ($_GET['token'] ?? '');
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return view('auth/reset_password', ['success' => false, 'message' => 'Lien de réinitialisation invalide ou expiré.', 'token' => '']);
        }
        view('auth/reset_password', ['token' => $token]);
    }

    /** POST /reset-password */
    public function resetPassword() {
        $token = (string) ($_POST['token'] ?? '');
        $fail = fn(string $msg) => view('auth/reset_password', ['success' => false, 'message' => $msg, 'token' => $token]);

        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return $fail('Session expirée ou invalide. Veuillez réessayer.');
        }
        if (!RateLimiter::attempt('reset_ip_' . RateLimiter::clientIp(), 10, 900)) {
            return $fail('Trop de tentatives. Réessayez plus tard.');
        }

        $password = $_POST['password'] ?? '';
        if ($password !== ($_POST['password_confirm'] ?? '')) {
            return $fail('Les mots de passe ne correspondent pas.');
        }
        if (!isValidPassword($password)) {
            return $fail(PASSWORD_POLICY_MESSAGE);
        }

        $stmt = $this->db->prepare("
            SELECT id, user_id FROM password_resets
            WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()
            LIMIT 1
        ");
        $stmt->execute([hash('sha256', $token)]);
        $reset = $stmt->fetch();

        if (!$reset) {
            return view('auth/reset_password', ['success' => false, 'message' => 'Lien de réinitialisation invalide ou expiré.', 'token' => '']);
        }

        $this->userModel->update($reset['user_id'], [
            'mot_de_passe' => hashPassword($password),
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);
        $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = ?")->execute([$reset['id']]);
        $this->audit($reset['user_id'], 'password_reset_done');

        return view('auth/reset_password', [
            'success' => true,
            'message' => 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.',
        ]);
    }

    // ------------------------------------------------------------------
    // Registration
    // ------------------------------------------------------------------

    /** POST /register/patient */
    public function registerPatient() {
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return view('auth/register_patient', ['error' => 'Session expirée ou invalide. Veuillez réessayer.']);
        }
        if (!RateLimiter::attempt('register_ip_' . RateLimiter::clientIp(), 10, 3600)) {
            return view('auth/register_patient', ['error' => 'Trop d\'inscriptions depuis cette adresse. Réessayez plus tard.']);
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $date_naissance = $_POST['date_naissance'] ?? '';
        $sexe = $_POST['sexe'] ?? '';
        $telephone = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');

        $errors = $this->validateIdentity($nom, $prenom, $email, $password, $_POST['password_confirm'] ?? '');
        if (!isValidDate($date_naissance) || strtotime($date_naissance) > time()) {
            $errors[] = 'La date de naissance est invalide.';
        }
        if (!in_array($sexe, ['M', 'F', 'Autre'], true)) {
            $errors[] = 'Le sexe est requis.';
        }
        if ($errors) {
            return view('auth/register_patient', ['errors' => $errors]);
        }

        try {
            $this->db->beginTransaction();
            $userId = $this->userModel->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => hashPassword($password),
                'role' => 'patient',
                'statut' => 'actif',
            ]);
            $this->patientModel->createPatient($userId, [
                'date_naissance' => $date_naissance,
                'sexe' => $sexe,
                'telephone' => $telephone ?: null,
                'adresse' => $adresse ?: null,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('Patient registration failed: ' . $e->getMessage());
            return view('auth/register_patient', ['error' => 'Erreur lors de l\'inscription. Veuillez réessayer.']);
        }

        loginUser($this->userModel->getUserById($userId));
        $this->audit($userId, 'register_patient');
        redirect('/onboarding');
    }

    /** POST /register/medecin */
    public function registerMedecin() {
        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            return view('auth/register_medecin', ['error' => 'Session expirée ou invalide. Veuillez réessayer.']);
        }
        if (!RateLimiter::attempt('register_ip_' . RateLimiter::clientIp(), 10, 3600)) {
            return view('auth/register_medecin', ['error' => 'Trop d\'inscriptions depuis cette adresse. Réessayez plus tard.']);
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $specialite = trim($_POST['specialite'] ?? '');
        $adresse_cabinet = trim($_POST['adresse_cabinet'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $numero_ordre = trim($_POST['numero_ordre'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $tarif = $_POST['tarif_consultation'] ?? '';

        $errors = $this->validateIdentity($nom, $prenom, $email, $password, $_POST['password_confirm'] ?? '');
        if ($specialite === '') $errors[] = 'La spécialité est requise.';
        if ($adresse_cabinet === '') $errors[] = 'L\'adresse du cabinet est requise.';
        if ($telephone === '') $errors[] = 'Le numéro de téléphone est requis.';
        if ($tarif !== '' && (!is_numeric($tarif) || $tarif < 0)) $errors[] = 'Le tarif est invalide.';
        if ($errors) {
            return view('auth/register_medecin', ['errors' => $errors]);
        }

        try {
            $this->db->beginTransaction();
            $userId = $this->userModel->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => hashPassword($password),
                'role' => 'medecin',
                'statut' => 'en_attente', // validated by an admin
            ]);
            $this->medecinModel->createMedecin($userId, [
                'specialite' => $specialite,
                'adresse_cabinet' => $adresse_cabinet,
                'telephone' => $telephone,
                'numero_ordre' => $numero_ordre ?: null,
                'description' => $description ?: null,
                'tarif_consultation' => $tarif !== '' ? (float) $tarif : null,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('Doctor registration failed: ' . $e->getMessage());
            return view('auth/register_medecin', ['error' => 'Erreur lors de l\'inscription. Veuillez réessayer.']);
        }

        $this->audit($userId, 'register_medecin');
        return view('auth/login', ['success' => 'Votre candidature a bien été enregistrée. Elle sera examinée par un administrateur sous peu.']);
    }

    private function validateIdentity(string $nom, string $prenom, string $email, string $password, string $confirm): array {
        $errors = [];
        if ($nom === '') $errors[] = 'Le nom est requis.';
        if ($prenom === '') $errors[] = 'Le prénom est requis.';
        if ($email === '') {
            $errors[] = 'L\'email est requis.';
        } elseif (!isValidEmail($email)) {
            $errors[] = 'Format d\'email invalide.';
        } elseif (emailExists($email)) {
            $errors[] = 'Cet email est déjà utilisé.';
        }
        if (!isValidPassword($password)) {
            $errors[] = PASSWORD_POLICY_MESSAGE;
        }
        if ($password !== $confirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }
        return $errors;
    }

    // ------------------------------------------------------------------
    // Logout
    // ------------------------------------------------------------------

    /** GET|POST /logout */
    public function logout() {
        logout();
    }
}
