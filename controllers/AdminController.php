<?php
/**
 * Controlleur Administrateur
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/BaseController.php';

class AdminController extends BaseController {
    private $adminModel;

    public function __construct() {
        requireRole('admin');
        $this->adminModel = new AdminModel();
    }

    /**
     * Secondary admins may not change primary admins; nobody may ban/delete themselves.
     */
    private function canManageUser(int $targetId): bool {
        if ($targetId === (int) getUserId()) {
            $this->setFlash('error', 'Vous ne pouvez pas modifier votre propre compte ici.');
            return false;
        }
        $target = $this->adminModel->getUserById($targetId);
        if (!$target) {
            $this->setFlash('error', 'Utilisateur introuvable.');
            return false;
        }
        if ($target['role'] === 'admin' && !$this->isPrimaryAdmin()) {
            $this->setFlash('error', 'Seul un administrateur principal peut modifier un administrateur.');
            return false;
        }
        return true;
    }

    /**
     * Affiche le dashboard administrateur
     */
    /**
     * Affiche le dashboard administrateur
     */
    public function dashboard() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        // Check if secondary admin and limit access if needed
        $adminType = $_SESSION['admin_type'] ?? 'secondary';

        $stats = $this->adminModel->getStatistics();
        $chartData = $this->adminModel->getChartData();
        $logs = $this->getSystemLogs(30); // Explicitly limit to 30 logs for dashboard
        $finance = $this->adminModel->getFinancialStats();
        $recentAppointments = $this->adminModel->getRecentAppointments(20); // Fetch last 20

        $this->render('../views/admin/dashboard.php', [
            'stats' => $stats,
            'chartData' => $chartData,
            'logs' => $logs,
            'finance' => $finance,
            'recentAppointments' => $recentAppointments
        ]);
    }

    /**
     * Liste des utilisateurs
     */
    public function users() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $users = $this->adminModel->getUsers($search, $limit, $offset);
        $totalUsers = $this->adminModel->countUsers($search);
        $totalPages = ceil($totalUsers / $limit);

        $this->render('../views/admin/users.php', [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search
        ]);
    }

    /**
     * Modifie le statut d'un utilisateur (Ban/Unban)
     */
    public function toggleUserStatus() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', 'Action non autorisée.');
            $this->redirect('/dashboard/admin/users');
        }

        $csrf = $_POST['csrf_token'] ?? '';
        if (!verifyCSRFToken($csrf)) {
            $this->setFlash('error', 'Session expirée ou invalide. Veuillez réessayer.');
            $this->redirect('/dashboard/admin/users');
        }

        $userId = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? null;

        if (!$this->canManageUser($userId)) {
            $this->redirect('/dashboard/admin/users');
        }

        if ($userId && in_array($status, ['actif', 'banni'], true)) {
            $this->adminModel->updateUserStatus($userId, $status);
            $this->setFlash('success', 'Statut utilisateur mis à jour.');
        } else {
            $this->setFlash('error', 'Paramètres invalides.');
        }

        $this->redirect('/dashboard/admin/users');
    }

    /**
     * Récupère les logs système
     */
    private function getSystemLogs($lines = 50) {
        // Fetch from Database Audit Logs instead of file
        $logs = [];
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT a.*, u.email, u.nom, u.prenom 
                                FROM audit_logs a 
                                LEFT JOIN users u ON a.user_id = u.id 
                                ORDER BY a.created_at DESC 
                                LIMIT :limit");
            $stmt->bindValue(':limit', (int)$lines, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Audit log query failed: ' . $e->getMessage());
            return ["Impossible de charger les logs."];
        }
    }

    /**
     * Supprime un utilisateur
     */
    public function deleteUser() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', 'Action non autorisée.');
            $this->redirect('/dashboard/admin/users');
        }

        $csrf = $_POST['csrf_token'] ?? '';
        if (!verifyCSRFToken($csrf)) {
            $this->setFlash('error', 'Session expirée ou invalide. Veuillez réessayer.');
            $this->redirect('/dashboard/admin/users');
        }

        $userId = (int) ($_POST['id'] ?? 0);

        if (!$this->canManageUser($userId)) {
            $this->redirect('/dashboard/admin/users');
        }

        if ($userId && $this->adminModel->deleteUser($userId)) {
            $this->setFlash('success', 'Utilisateur supprimé.');
        } else {
            $this->setFlash('error', 'Erreur lors de la suppression.');
        }

        $this->redirect('/dashboard/admin/users');
    }

    /**
     * Affiche les paramètres
     */
    public function settings() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        $settingsFile = __DIR__ . '/../config/settings.json';
        $settings = [];
        if (file_exists($settingsFile)) {
            $settings = json_decode(file_get_contents($settingsFile), true);
        }

        // Defaults
        // Default settings logic...
        $settings = array_merge([
            'site_name' => 'Salt & Pepper Care',
            'contact_email' => 'contact@example.com',
            'default_duration' => 30,
            'maintenance_mode' => false
        ], $settings);

        $this->render('../views/admin/settings.php', [
            'settings' => $settings,
            'logs' => ($_GET['tab'] ?? '') === 'logs' ? $this->getSystemLogs(100) : [],
        ]);
    }

    /**
     * Met à jour les paramètres
     */
    public function updateSettings() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        $csrf = $_POST['csrf_token'] ?? '';
        if (!verifyCSRFToken($csrf)) {
            $this->setFlash('error', 'Session expirée ou invalide. Veuillez réessayer.');
            $this->redirect('/dashboard/admin/settings');
        }

        $email = trim($_POST['contact_email'] ?? '');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Adresse email de contact invalide.');
            $this->redirect('/dashboard/admin/settings');
        }

        $data = [
            'site_name' => trim($_POST['site_name'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'default_duration' => max(5, min(240, intval($_POST['default_duration'] ?? 30))),
            'maintenance_mode' => isset($_POST['maintenance_mode'])
        ];

        $settingsFile = __DIR__ . '/../config/settings.json';
        file_put_contents($settingsFile, json_encode($data, JSON_PRETTY_PRINT));

        $this->setFlash('success', 'Paramètres mis à jour.');
        $this->redirect('/dashboard/admin/settings');
    }

    /**
     * Génère un rapport PDF ou Excel
     */
    public function exportReport($params = []) {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        $format = $params['format'] ?? 'csv';

        if ($format === 'csv') {
            $filename = 'rapport_rendezvous_' . date('Y-m-d') . '.csv';
            
            // Fetch data
            $chartData = $this->adminModel->getChartData(); // Reusing chart data for simplicity, or fetch full logs
            // Better: fetch all appointments
            // Let's assume we want a list of recent appointments
            // We need a method in AdminModel for this, or reuse existing
            // For now, let's export the chart data as a summary
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Date', 'Nombre de Rendez-vous']);
            
            foreach ($chartData as $row) {
                fputcsv($output, [$row['date'], $row['count']]);
            }
            
            fclose($output);
            exit();
        }

        $this->redirect('/dashboard/admin');
    }

    /**
     * Gestion des Symptômes
     */
    public function symptoms() {
        if (!$this->isAdmin()) { $this->redirect('index.php'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf('/dashboard/admin/symptoms');
            if (isset($_POST['action']) && $_POST['action'] === 'delete') {
                $this->adminModel->deleteSymptom((int) ($_POST['id'] ?? 0));
                $this->setFlash('success', 'Symptôme supprimé.');
            } else {
                $data = [
                    'name' => trim($_POST['name'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                    'recommended_specialty' => trim($_POST['recommended_specialty'] ?? '')
                ];
                if ($data['name'] === '') {
                    $this->setFlash('error', 'Le nom du symptôme est requis.');
                } else {
                    $this->adminModel->addSymptom($data);
                    $this->setFlash('success', 'Symptôme ajouté.');
                }
            }
            $this->redirect('/dashboard/admin/symptoms');
        }

        $symptoms = $this->adminModel->getSymptoms();
        $this->render('../views/admin/symptoms.php', ['symptoms' => $symptoms]);
    }

    /**
     * Gestion des Assurances
     */
    public function insurances() {
        if (!$this->isAdmin()) { $this->redirect('index.php'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf('/dashboard/admin/insurances');
            if (isset($_POST['action']) && $_POST['action'] === 'delete') {
                $this->adminModel->deleteInsurance((string) ($_POST['code'] ?? ''));
                $this->setFlash('success', 'Assurance supprimée.');
            } else {
                $data = [
                    'code' => strtoupper(trim($_POST['code'] ?? '')),
                    'name' => trim($_POST['name'] ?? '')
                ];
                if (!preg_match('/^[A-Z0-9_-]{2,50}$/', $data['code']) || $data['name'] === '') {
                    $this->setFlash('error', 'Code (lettres, chiffres, - ou _) et nom requis.');
                } else {
                    try {
                        $this->adminModel->addInsurance($data);
                        $this->setFlash('success', 'Assurance ajoutée.');
                    } catch (PDOException $e) {
                        $this->setFlash('error', "Ce code d'assurance existe déjà.");
                    }
                }
            }
            $this->redirect('/dashboard/admin/insurances');
        }

        $insurances = $this->adminModel->getInsurances();
        $this->render('../views/admin/insurances.php', ['insurances' => $insurances]);
    }

    /**
     * Modération Forum
     */
    public function forum_moderation() {
        if (!$this->isAdmin()) { $this->redirect('index.php'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
            requireCsrf('/dashboard/admin/forum_moderation');
            $this->adminModel->deleteForumPost((int) ($_POST['id'] ?? 0));
            $this->setFlash('success', 'Post supprimé.');
            $this->redirect('/dashboard/admin/forum_moderation');
        }

        $posts = $this->adminModel->getForumPosts();
        $this->render('../views/admin/forum_moderation.php', ['posts' => $posts]);
    }

    /**
     * Santé Système
     */
    public function system_health() {
        if (!$this->isAdmin()) { $this->redirect('index.php'); }

        $dbStats = $this->adminModel->getDBStats();
        $phpVersion = phpversion();
        $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'n/a';
        
        $errorLogPath = ini_get('error_log');
        $errorLogSize = ($errorLogPath && is_file($errorLogPath)) ? filesize($errorLogPath) : 0;
        
        $stats = [
            'db_size_mb' => $dbStats['size_mb'],
            'php_version' => $phpVersion,
            'server' => $serverSoftware,
            'error_log_size' => round($errorLogSize / 1024, 2) . ' KB'
        ];

        $this->render('../views/admin/health.php', ['stats' => $stats]);
    }

    /**
     * Crée un nouveau compte administrateur
     */
    public function createAdmin() {
        if (!$this->isPrimaryAdmin()) {
            $this->setFlash('error', 'Seul un administrateur principal peut créer d\'autres administrateurs.');
            $this->redirect('/dashboard/admin/users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $this->setFlash('error', 'Session expirée.');
                $this->redirect('/dashboard/admin/users');
            }

            $data = [
                'nom' => trim($_POST['nom'] ?? ''),
                'prenom' => trim($_POST['prenom'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? ''
            ];

            if ($data['nom'] === '' || $data['prenom'] === '' || !isValidEmail($data['email'])) {
                $this->setFlash('error', 'Nom, prénom et email valide requis.');
                $this->redirect('/dashboard/admin/users');
            }
            if (!isValidPassword($data['password'])) {
                $this->setFlash('error', PASSWORD_POLICY_MESSAGE);
                $this->redirect('/dashboard/admin/users');
            }
            if (emailExists($data['email'])) {
                $this->setFlash('error', 'Cet email est déjà utilisé.');
                $this->redirect('/dashboard/admin/users');
            }

            if ($this->adminModel->createAdminAccount($data)) {
                $this->setFlash('success', 'Administrateur secondaire créé avec succès.');
            } else {
                $this->setFlash('error', 'Erreur lors de la création.');
            }
            $this->redirect('/dashboard/admin/users');
        }
    }

    /**
     * Gestion du profil administrateur
     */
    public function profile() {
        if (!$this->isAdmin()) {
            $this->redirect('index.php');
        }

        $userId = $_SESSION['user_id'];
        $user = $this->adminModel->getUserById($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $this->setFlash('error', 'Session expirée.');
                $this->redirect('/dashboard/admin/profile');
            }

            $data = [
                'nom' => trim($_POST['nom'] ?? ''),
                'prenom' => trim($_POST['prenom'] ?? ''),
                'email' => trim($_POST['email'] ?? '')
            ];

            if ($data['nom'] === '' || $data['prenom'] === '' || !isValidEmail($data['email'])) {
                $this->setFlash('error', 'Nom, prénom et email valide requis.');
                $this->redirect('/dashboard/admin/profile');
            }
            if (strcasecmp($data['email'], $user['email']) !== 0 && emailExists($data['email'])) {
                $this->setFlash('error', 'Cet email est déjà utilisé.');
                $this->redirect('/dashboard/admin/profile');
            }

            // Password update if provided: requires the current password
            if (!empty($_POST['password'])) {
                if (!password_verify($_POST['current_password'] ?? '', $user['mot_de_passe'])) {
                    $this->setFlash('error', 'Mot de passe actuel incorrect.');
                    $this->redirect('/dashboard/admin/profile');
                }
                if ($_POST['password'] !== ($_POST['password_confirm'] ?? '')) {
                    $this->setFlash('error', 'Les mots de passe ne correspondent pas.');
                    $this->redirect('/dashboard/admin/profile');
                }
                if (!isValidPassword($_POST['password'])) {
                    $this->setFlash('error', PASSWORD_POLICY_MESSAGE);
                    $this->redirect('/dashboard/admin/profile');
                }
                $data['password'] = $_POST['password'];
            }

            if ($this->adminModel->updateProfile($userId, $data)) {
                // Update session
                $_SESSION['nom'] = $data['nom'];
                $_SESSION['prenom'] = $data['prenom'];
                $_SESSION['email'] = $data['email'];
                
                $this->setFlash('success', 'Profil mis à jour avec succès.');
            } else {
                $this->setFlash('error', 'Erreur lors de la mise à jour.');
            }
            $this->redirect('/dashboard/admin/profile');
        }

        $this->render('../views/admin/profile.php', ['user' => $user]);
    }

    /**
     * Vérifie si l'utilisateur est administrateur principal
     */
    private function isPrimaryAdmin() {
        return $this->isAdmin() && ($_SESSION['admin_type'] ?? '') === 'primary';
    }

    /**
     * Vérifie si l'utilisateur est administrateur
     */
    private function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
}
