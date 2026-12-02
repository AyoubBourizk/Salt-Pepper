<?php
/**
 * Contrôleur Patient
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../models/Disponibilite.php';
require_once __DIR__ . '/../models/Message.php';

class PatientController {
    private $db;
    private $patientModel;
    private $medecinModel;
    private $rdvModel;
    private $disponibiliteModel;
    private $messageModel;
    private $consentModel;
    
    public function __construct() {
        requireRole('patient');
        $this->db = Database::getInstance()->getConnection();
        $this->patientModel = new Patient($this->db);
        $this->medecinModel = new Medecin($this->db);
        $this->rdvModel = new RendezVous($this->db);
        $this->disponibiliteModel = new Disponibilite($this->db);
        $this->messageModel = new Message($this->db);
        require_once __DIR__ . '/../models/Consent.php';
        $this->consentModel = new Consent($this->db);
    }

    /**
     * Dashboard Patient (Route Controller)
     */
    public function dashboard() {
        // Prevent browser caching
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        $profileData = $this->getProfile();
        $patient = $profileData['patient'];
        $medicalInfo = $profileData['medical_info'];
        

        if (!$patient) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil patient introuvable. Veuillez vous reconnecter.'];
            redirect('/logout');
        }
        
        $upcomingAppointments = $this->getRendezVousAVenir();
        $pastAppointments = $this->getRendezVousPasses();
        
        view('patient/dashboard', [
            'patient' => $patient,
            'medical_info' => $medicalInfo,
            'upcomingAppointments' => $upcomingAppointments,
            'pastAppointments' => $pastAppointments
        ]);
    }
    
    /**
     * Obtenir le profil du patient connecté
     */
    public function getProfile() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        $medicalInfo = $this->patientModel->getMedicalInfo($userId);
        $consents = $this->consentModel->getAll($userId);
        return ['patient' => $patient, 'medical_info' => $medicalInfo, 'consents' => $consents];
    }

    public function saveConsents() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            $redirectUrl = $_POST['redirect_to'] ?? '/dashboard/patient/settings';

            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect($redirectUrl);
                return;
            }
            $userId = getUserId();
            foreach (['email_notifications','sms_notifications','data_sharing'] as $type) {
                $value = isset($_POST[$type]) ? 1 : 0;
                $this->consentModel->set($userId, $type, $value);
            }
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Préférences enregistrées.'];
            redirect($redirectUrl);
            return;
        }
        return null;
    }
    
    /**
     * Mettre à jour le profil du patient
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
                redirect('/dashboard/patient/profile');
                return null;
            }
            $userId = getUserId();
            $patient = $this->patientModel->getByUserId($userId);
            
            if (!$patient) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil patient introuvable.'];
                redirect('/dashboard/patient/profile');
                return null;
            }
            
            $data = [
                'telephone' => trim($_POST['telephone'] ?? ''),
                'adresse' => trim($_POST['adresse'] ?? '')
            ];
            
            $result = $this->patientModel->updatePatient($userId, $data);
            
            if ($result) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Profil mis à jour avec succès.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de la mise à jour.'];
            }
            redirect('/dashboard/patient/profile');
        }
        return null;
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            $redirectUrl = $_POST['redirect_to'] ?? '/dashboard/patient/settings';

            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect($redirectUrl);
                return;
            }
            $userId = getUserId();
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Tous les champs sont requis.'];
                redirect($redirectUrl);
                return;
            }
            
            if ($newPassword !== $confirmPassword) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Les mots de passe ne correspondent pas.'];
                redirect($redirectUrl);
                return;
            }
            
            $user = $this->patientModel->getUserById($userId);
            if (!password_verify($currentPassword, $user['mot_de_passe'])) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Mot de passe actuel incorrect.'];
                redirect($redirectUrl);
                return;
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $this->patientModel->update($userId, ['mot_de_passe' => $hashedPassword]);
            
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Mot de passe mis à jour.'];
            
            redirect($redirectUrl);
            return;
        }
        return null;
    }
    
    /**
     * Obtenir tous les médecins disponibles
     */
    public function getMedecins($specialite = null) {
        if ($specialite) {
            return $this->medecinModel->searchBySpecialty($specialite);
        }
        return $this->medecinModel->getAll();
    }
    
    /**
     * Obtenir les spécialités disponibles
     */
    public function getSpecialites() {
        return $this->medecinModel->getSpecialites();
    }
    
    /**
     * Obtenir les rendez-vous du patient connecté
     */
    public function getRendezVous($statut = null) {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        if (!$patient) {
            return [];
        }
        
        return $this->rdvModel->getRendezVousByPatient($patient['id'], $statut);
    }
    
    /**
     * Obtenir les rendez-vous à venir du patient
     */
    public function getRendezVousAVenir() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        if (!$patient) {
            return [];
        }
        
        return $this->rdvModel->getRendezVousAVenirByPatient($patient['id']);
    }
    
    /**
     * Obtenir les rendez-vous passés du patient
     */
    public function getRendezVousPasses() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        if (!$patient) {
            return [];
        }
        
        return $this->rdvModel->getRendezVousPassesByPatient($patient['id']);
    }
    
    /**
     * Obtenir les créneaux disponibles pour un médecin à une date donnée
     */
    public function getCreneauxDisponibles($id_medecin, $date, $duree = 30) {
        return $this->disponibiliteModel->getCreneauxDisponibles($id_medecin, $date, $duree);
    }
    
    /**
     * Créer un nouveau rendez-vous
     */
    public function createRendezVous() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
                redirect('/rendezvous/new');
                return;
            }
            $userId = getUserId();
            $patient = $this->patientModel->getByUserId($userId);
            
            if (!$patient) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil patient introuvable.'];
                redirect('/dashboard/patient');
                return;
            }
            
            $id_medecin = intval($_POST['id_medecin'] ?? 0);
            $date_rdv = $_POST['date_rdv'] ?? '';
            $heure_rdv = $_POST['heure_rdv'] ?? '';
            $motif = trim($_POST['motif'] ?? '');
            
            // Validation
            $errors = [];
            
            if (empty($id_medecin)) {
                $errors[] = 'Veuillez sélectionner un médecin.';
            }
            
            if (empty($date_rdv)) {
                $errors[] = 'La date est requise.';
            } elseif (!isValidRendezVousDate($date_rdv)) {
                $errors[] = 'La date doit être valide et ne peut pas être dans le passé.';
            }
            
            if (empty($heure_rdv)) {
                $errors[] = 'L\'heure est requise.';
            } elseif (!isValidTime($heure_rdv)) {
                $errors[] = 'Le format de l\'heure est invalide.';
            }
            
            if (!empty($errors)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => implode('. ', $errors)];
                redirect('/rendezvous/new');
                return;
            }
            
            // Vérifier si le médecin existe
            $medecin = $this->medecinModel->getById($id_medecin);
            if (!$medecin) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Médecin introuvable.'];
                redirect('/rendezvous/new');
                return;
            }

            // Gérer le membre de la famille (si sélectionné)
            $targetPatientId = $patient['id'];
            if (isset($_POST['id_patient']) && !empty($_POST['id_patient'])) {
                $requestedPatientId = intval($_POST['id_patient']);
                
                // Vérifier que ce patient est bien un membre de la famille du user connecté
                // On vérifie si c'est le patient lui-même OU un sous-compte
                if ($requestedPatientId != $patient['id']) {
                    $familyMembers = $this->patientModel->getFamilyMembers($patient['id']);
                    $isFamily = false;
                    $familyMemberName = '';
                    foreach ($familyMembers as $member) {
                        if ($member['id'] == $requestedPatientId) {
                            $isFamily = true;
                            $familyMemberName = $member['prenom'] . ' ' . $member['nom'];
                            break;
                        }
                    }
                    
                    if ($isFamily) {
                        $targetPatientId = $requestedPatientId;
                    } else {
                        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'L\'utilisateur sélectionné ne fait pas partie de votre famille.'];
                        redirect('/rendezvous/new');
                        return;
                    }
                }
            }
            
            // Vérifier si le créneau est disponible (vérifie disponibilités + rendez-vous)
            if (!$this->rdvModel->isCreneauDisponible($id_medecin, $date_rdv, $heure_rdv, true)) {
                $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Ce créneau n\'est pas disponible ou n\'est pas dans les horaires du médecin.'];
                redirect('/rendezvous/new');
                return;
            }
            
            // Créer le rendez-vous
            try {
                $rdvId = $this->rdvModel->create([
                    'id_patient' => $targetPatientId, // Use the targeted patient ID
                    'id_medecin' => $id_medecin,
                    'date_rdv' => $date_rdv,
                    'heure_rdv' => $heure_rdv,
                    'statut' => 'en_attente',
                    'motif' => $motif ?: null
                ]);

                if (!$rdvId) {
                    throw new Exception("Erreur lors de l'insertion en base de données.");
                }

                
                // Audit: création de rendez-vous
                require_once __DIR__ . '/../models/AuditLog.php';
                (new AuditLog($this->db))->log($userId, 'appointment_created', 'rendezvous', $rdvId, [
                    'date' => $date_rdv,
                    'heure' => $heure_rdv,
                    'id_medecin' => $id_medecin,
                    'patient_id' => $targetPatientId
                ]);

                // Store appointment details in session for confirmation page
                $_SESSION['appointment_confirmation'] = [
                    'id' => $rdvId,
                    'medecin_nom' => $medecin['nom'] . ' ' . $medecin['prenom'],
                    'specialite' => $medecin['specialite'],
                    'date' => $date_rdv,
                    'heure' => $heure_rdv,
                    'motif' => $motif
                ];
                
                redirect('/rendezvous/confirmation');
                return;
                
            } catch (Exception $e) {
                error_log('Appointment creation failed: ' . $e->getMessage());
                setFlash('danger', 'Erreur lors de la création du rendez-vous.');
                redirect('/rendezvous/new');
                return;
            }
        }
        
        return null;
    }
    
    /**
     * Annuler un rendez-vous
     */
    public function cancelRendezVous($rdvId, $justification = null) {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        if (!$patient) {
            return ['success' => false, 'message' => 'Profil patient introuvable.'];
        }
        
        $rdv = $this->rdvModel->getRendezVousById($rdvId);
        
        if (!$rdv || $rdv['patient_id'] != $patient['id']) {
            return ['success' => false, 'message' => 'Rendez-vous introuvable ou accès non autorisé.'];
        }
        
        if ($rdv['statut'] === 'annule') {
            return ['success' => false, 'message' => 'Ce rendez-vous est déjà annulé.'];
        }
        
        if ($rdv['statut'] === 'termine') {
            return ['success' => false, 'message' => 'Impossible d\'annuler un rendez-vous terminé.'];
        }
        
        // Update status and notes if justification provided
        $notes = $justification ? "Annulation : " . $justification : null;
        $result = $this->rdvModel->updateStatut($rdvId, 'annule', $notes);
        
        if ($result) {
            // Waitlist Automation (Code hidden for brevity...)
            return ['success' => true, 'message' => 'Rendez-vous annulé avec succès.'];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de l\'annulation.'];
    }

    /**
     * Handle Cancel Rendez-vous (POST)
     */
    public function handleCancelRendezVous() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/patient');
                return;
            }
            
            $id = $_POST['id'] ?? null;
            $justification = $_POST['justification'] ?? null;
            
            if (!$id) { redirect('/dashboard/patient'); return; }
            
            $result = $this->cancelRendezVous($id, $justification); 
            
            $_SESSION['flash_message'] = [
                'type' => $result['success'] ? 'success' : 'danger',
                'message' => $result['message']
            ];
            
            redirect('/dashboard/patient');
            return;
        }
        redirect('/dashboard/patient');
    }
    /**
     * Téléverser un avatar
     */
    public function uploadAvatar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
                redirect('/dashboard/patient/profile');
                return null;
            }
            $userId = getUserId();

            try {
                $filename = storeUpload($_FILES['avatar'] ?? [], IMAGE_MIME_TYPES, __DIR__ . '/../uploads/avatars', 2 * 1024 * 1024);
                $this->patientModel->update($userId, ['avatar_url' => 'uploads/avatars/' . $filename]);
                setFlash('success', 'Avatar mis à jour avec succès.');
            } catch (RuntimeException $e) {
                setFlash('danger', $e->getMessage());
            }
            redirect('/dashboard/patient/profile');
        }
        return null;
    }

    /**
     * Sauvegarder les informations médicales (Onboarding)
     */
    /**
     * GET /dashboard/patient/prescriptions
     */
    public function prescriptions() {
        $patient = $this->patientModel->getByUserId(getUserId());
        $stmt = $this->db->prepare("
            SELECT o.id, o.texte, o.date_prescription, o.statut,
                   u.nom AS medecin_nom, u.prenom AS medecin_prenom, m.specialite
            FROM ordonnances o
            JOIN medecins m ON o.medecin_id = m.id
            JOIN users u ON m.id_user = u.id
            WHERE o.patient_id = ?
            ORDER BY o.date_prescription DESC
        ");
        $stmt->execute([$patient['id'] ?? 0]);
        view('patient/prescriptions', ['prescriptions' => $stmt->fetchAll(), 'patient' => $patient]);
    }

    /**
     * GET /onboarding - medical questionnaire shown right after registration
     */
    public function onboarding() {
        view('patient/medical_info_form');
    }

    public function saveMedicalInfo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
                redirect('/dashboard/patient/profile');
                return null;
            }
            $userId = getUserId();
            
            $data = [
                'groupe_sanguin' => $_POST['groupe_sanguin'] ?? null,
                'allergies' => trim($_POST['allergies'] ?? ''),
                'antecedents' => trim($_POST['antecedents'] ?? ''),
                'traitements_actuels' => trim($_POST['traitements_actuels'] ?? ''),
                'medecin_traitant' => trim($_POST['medecin_traitant'] ?? ''),
                'personne_contact' => trim($_POST['personne_contact'] ?? ''),
                'telephone_contact' => trim($_POST['telephone_contact'] ?? '')
            ];
            
            $result = $this->patientModel->saveMedicalInfo($userId, $data);
            
            if ($result) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Informations enregistrées avec succès.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de l\'enregistrement.'];
            }
            redirect('/dashboard/patient/profile');
        }
        
        return null;
    }

    /**
     * Liste des médecins (pour la messagerie)
     */
    public function getDoctorsList() {
        $sql = "SELECT u.id AS id, u.nom, u.prenom, m.specialite 
                FROM medecins m 
                JOIN users u ON m.id_user = u.id 
                WHERE u.statut = 'actif' 
                ORDER BY u.nom, u.prenom";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Envoyer un message (patient -> médecin)
     */
    public function sendMessage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                return ['success' => false, 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
            }
            $senderId = getUserId();
            $receiverId = $_POST['receiver_id'] ?? '';
            $subject = trim($_POST['sujet'] ?? '');
            $body = trim($_POST['corps'] ?? '');

            if (empty($receiverId) || empty($subject) || empty($body)) {
                setFlash('danger', 'Tous les champs sont requis.');
                redirect('/dashboard/patient/messages');
            }

            // Patients may only write to active doctors
            $allowedIds = array_map('intval', array_column($this->getDoctorsList(), 'id'));
            if (!in_array((int) $receiverId, $allowedIds, true)) {
                setFlash('danger', 'Destinataire invalide.');
                redirect('/dashboard/patient/messages');
            }

            try {
                $this->messageModel->send($senderId, (int)$receiverId, $subject, $body);
                setFlash('success', 'Message envoyé avec succès.');
            } catch (Exception $e) {
                error_log('Message send failed: ' . $e->getMessage());
                setFlash('danger', "Erreur lors de l'envoi du message.");
            }
            redirect('/dashboard/patient/messages');
        }
        return null;
    }

    /**
     * Messages reçus et envoyés
     */
    public function getMessages() {
        $userId = getUserId();
        $sqlReceived = "SELECT m.*, u.nom, u.prenom 
                        FROM messages m 
                        JOIN users u ON m.sender_user_id = u.id 
                        WHERE m.receiver_user_id = ? 
                        ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($sqlReceived);
        $stmt->execute([$userId]);
        $received = $stmt->fetchAll();

        $sqlSent = "SELECT m.*, u.nom, u.prenom 
                    FROM messages m 
                    JOIN users u ON m.receiver_user_id = u.id 
                    WHERE m.sender_user_id = ? 
                    ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($sqlSent);
        $stmt->execute([$userId]);
        $sent = $stmt->fetchAll();

        return ['received' => $received, 'sent' => $sent];
    }

    /**
     * Page de messagerie
     */
    public function messages() {
        $messages = $this->getMessages();
        $doctors = $this->getDoctorsList();
        
        view('patient/messages', [
            'messages' => $messages,
            'doctors' => $doctors,
        ]);
    }

    /**
     * Gérer la liste d'attente
     */
    public function waitlist() {
        require_once __DIR__ . '/../models/Waitlist.php';
        $waitlistModel = new Waitlist($this->db);
        $userId = getUserId();
        
        // Get patient ID
        $patient = $this->patientModel->getByUserId($userId);
        $waitlists = $waitlistModel->getByPatient($patient['id']);
        
        view('patient/waitlist', ['waitlists' => $waitlists]);
    }

    /**
     * Afficher la chronologie médicale
     */
    public function timeline() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        // Fetch all events
        $events = [];

        // Appointments
        $stmt = $this->db->prepare("
            SELECT 'appointment' as type, r.date_rdv as event_date, r.heure_rdv, r.statut, 
                   u.nom as medecin_nom, u.prenom as medecin_prenom, m.specialite, r.motif
            FROM rendezvous r
            JOIN medecins m ON r.id_medecin = m.id
            JOIN users u ON m.id_user = u.id
            WHERE r.id_patient = ?
        ");
        $stmt->execute([$patient['id']]);
        $appointments = $stmt->fetchAll();
        foreach ($appointments as $apt) {
            $events[] = [
                'type' => 'appointment',
                'date' => $apt['event_date'] . ' ' . $apt['heure_rdv'],
                'title' => 'Rendez-vous avec Dr. ' . $apt['medecin_prenom'] . ' ' . $apt['medecin_nom'],
                'details' => $apt['specialite'] . ' - ' . ($apt['motif'] ?: 'Consultation'),
                'status' => $apt['statut']
            ];
        }

        // Prescriptions
        $stmt = $this->db->prepare("
            SELECT 'prescription' as type, o.date_prescription as event_date, o.texte as medicaments,
                   u.nom as medecin_nom, u.prenom as medecin_prenom
            FROM ordonnances o
            JOIN medecins m ON o.medecin_id = m.id
            JOIN users u ON m.id_user = u.id
            WHERE o.patient_id = ?
        ");
        $stmt->execute([$patient['id']]);
        $prescriptions = $stmt->fetchAll();
        foreach ($prescriptions as $presc) {
            $events[] = [
                'type' => 'prescription',
                'date' => $presc['event_date'],
                'title' => 'Ordonnance de Dr. ' . $presc['medecin_prenom'] . ' ' . $presc['medecin_nom'],
                'details' => $presc['medicaments'],
                'status' => null
            ];
        }

        // Documents
        $stmt = $this->db->prepare("
            SELECT 'document' as type, d.created_at as event_date, d.titre, d.file_url,
                   u.nom as medecin_nom, u.prenom as medecin_prenom
            FROM dossiers d
            JOIN medecins m ON d.medecin_id = m.id
            JOIN users u ON m.id_user = u.id
            WHERE d.patient_id = ?
        ");
        $stmt->execute([$patient['id']]);
        $documents = $stmt->fetchAll();
        foreach ($documents as $doc) {
            $events[] = [
                'type' => 'document',
                'date' => $doc['event_date'],
                'title' => $doc['titre'],
                'details' => 'Téléversé par Dr. ' . $doc['medecin_prenom'] . ' ' . $doc['medecin_nom'],
                'status' => null
            ];
        }

        // Sort by date DESC
        usort($events, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        view('patient/timeline', ['events' => $events]);
    }
    
    /**
     * Rejoindre la liste d'attente
     */
    public function joinWaitlist() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../models/Waitlist.php';
            $waitlistModel = new Waitlist($this->db);
            $userId = getUserId();
            $patient = $this->patientModel->getByUserId($userId);
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/patient/waitlist');
                return;
            }
            
            $action = $_POST['action'] ?? '';
            
            if ($action === 'join') {
                $data = [
                    'id_patient' => $patient['id'],
                    'id_medecin' => (int) ($_POST['id_medecin'] ?? 0),
                    'preferred_date' => $_POST['preferred_date'] ?? '',
                    'preferred_time_start' => $_POST['preferred_time_start'] ?? '',
                    'preferred_time_end' => $_POST['preferred_time_end'] ?? ''
                ];
                if (!$data['id_medecin'] || !isValidRendezVousDate($data['preferred_date'])) {
                    setFlash('danger', 'Veuillez choisir un médecin et une date valide.');
                    redirect('/dashboard/patient/waitlist');
                }
                $waitlistModel->add($data);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Ajouté à la liste d\'attente.'];
            } elseif ($action === 'remove') {
                $waitlistModel->removeForPatient((int) ($_POST['id'] ?? 0), (int) $patient['id']);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Retiré de la liste d\'attente.'];
            }
            
            redirect('/dashboard/patient/waitlist'); 
        }
        redirect('/dashboard/patient/waitlist'); 
    }
    
    /**
     * Symptom Checker
     */
    public function symptomChecker() {
        $symptoms = $this->db->query("SELECT * FROM symptoms ORDER BY id")->fetchAll();
        $recommendation = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide. Veuillez réessayer.'];
                redirect('/dashboard/patient/symptoms');
                return;
            }
            $selectedSymptoms = $_POST['symptoms'] ?? [];
            if (!empty($selectedSymptoms)) {
                // Simple recommendation based on severity
                $placeholders = str_repeat('?,', count($selectedSymptoms) - 1) . '?';
                $stmt = $this->db->prepare("SELECT MAX(gravite_level) as max_severity 
                                        FROM symptoms 
                                        WHERE id IN ($placeholders)");
                $stmt->execute($selectedSymptoms);
                $result = $stmt->fetch();
                
                // Basic recommendation logic based on severity
                if ($result && $result['max_severity'] >= 3) {
                    $recommendation = 'Médecine d\'urgence';
                } else if ($result && $result['max_severity'] >= 2) {
                    $recommendation = 'Médecine générale';
                } else {
                    $recommendation = 'Médecine générale';
                }
            }
        }
        
        view('patient/symptom_checker', ['symptoms' => $symptoms, 'recommendation' => $recommendation]);
    }

    public function vaccinations() {
        require_once __DIR__ . '/../models/Vaccination.php';
        $vaccinationModel = new Vaccination($this->db);
        $userId = getUserId();
        
        $patient = $this->patientModel->getByUserId($userId);
        $vaccinations = $vaccinationModel->getByPatient($patient['id']);
        
        view('patient/vaccinations', ['vaccinations' => $vaccinations]); 
    }

    public function documents() {
        $userId = getUserId();
        // Get patient ID
        $patient = $this->patientModel->getByUserId($userId);
        
        if (!$patient) {
            redirect('/login'); // Or handling error
            return;
        }

        // Query dossiers table
        $stmt = $this->db->prepare("
            SELECT d.*, m.nom as medecin_nom, m.prenom as medecin_prenom
            FROM dossiers d
            LEFT JOIN medecins med ON d.medecin_id = med.id
            LEFT JOIN users m ON med.id_user = m.id
            WHERE d.patient_id = ?
            ORDER BY d.created_at DESC
        ");
        $stmt->execute([$patient['id']]);
        $documents = $stmt->fetchAll();

        // Lab results attached to appointments
        $stmt = $this->db->prepare("
            SELECT r.id, r.date_rdv, m.nom as medecin_nom, m.prenom as medecin_prenom
            FROM rendezvous r
            JOIN medecins med ON r.id_medecin = med.id
            JOIN users m ON med.id_user = m.id
            WHERE r.id_patient = ? AND r.lab_results_file IS NOT NULL AND r.lab_results_file <> ''
            ORDER BY r.date_rdv DESC
        ");
        $stmt->execute([$patient['id']]);
        $labResults = $stmt->fetchAll();

        view('patient/documents', ['documents' => $documents, 'labResults' => $labResults]);
    }

    /**
     * POST /dashboard/patient/review — rate the doctor of a completed appointment.
     */
    public function addReview() {
        $rdvId = (int) ($_POST['rdv_id'] ?? 0);
        $back = "/rendezvous/$rdvId";
        requireCsrf($back);

        $patient = $this->patientModel->getByUserId(getUserId());
        $rdv = $rdvId ? $this->rdvModel->getRendezVousById($rdvId) : null;

        if (!$patient || !$rdv || (int) $rdv['id_patient'] !== (int) $patient['id'] || $rdv['statut'] !== 'termine') {
            setFlash('danger', 'Vous ne pouvez pas évaluer ce rendez-vous.');
            redirect('/dashboard/patient');
        }

        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating < 1 || $rating > 5 || $comment === '' || mb_strlen($comment) > 2000) {
            setFlash('danger', 'Veuillez choisir une note de 1 à 5 et écrire un commentaire.');
            redirect($back);
        }

        require_once __DIR__ . '/../models/Review.php';
        $reviewModel = new Review($this->db);
        if ($reviewModel->hasReviewed($patient['id'], $rdv['id_medecin'])) {
            setFlash('danger', 'Vous avez déjà laissé un avis pour ce médecin.');
            redirect($back);
        }

        $reviewModel->add([
            'id_patient' => $patient['id'],
            'id_medecin' => $rdv['id_medecin'],
            'rating' => $rating,
            'comment' => $comment,
        ]);
        setFlash('success', 'Merci pour votre avis !');
        redirect($back);
    }

    public function familyMembers() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        $familyMembers = $this->patientModel->getFamilyMembers($patient['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/patient/family');
                return;
            }
            $action = $_POST['action'] ?? '';
            
            if ($action === 'add') {
                $data = [
                    'nom' => $_POST['nom'] ?? '',
                    'prenom' => $_POST['prenom'] ?? '',
                    'date_naissance' => $_POST['date_naissance'] ?? '',
                    'sexe' => $_POST['sexe'] ?? '',
                    'relationship' => $_POST['relationship'] ?? 'enfant',
                    'email' => $_POST['email'] ?? null 
                ];
                
                // Simple validation
                if (empty($data['nom']) || empty($data['prenom']) || empty($data['date_naissance'])) {
                     $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Tous les champs obligatoires doivent être remplis.'];
                } else {
                    $this->patientModel->createSubAccount($patient['id'], $data);
                    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Membre ajouté avec succès.'];
                    redirect('/dashboard/patient/family');
                }
            }
        }
        
        view('patient/family_members', ['familyMembers' => $familyMembers]);
    }
    
    /**
     * New Rendez-vous page
     */
    public function newRendezVous() {
        $specialites = $this->getSpecialites();
        $medecins = [];
        $selectedSpecialite = $_GET['specialite'] ?? '';
        
        if ($selectedSpecialite) {
            $medecins = $this->getMedecins($selectedSpecialite);
        }
        
        view('patient/rendezvous_new', [
            'specialites' => $specialites,
            'medecins' => $medecins,
            'selectedSpecialite' => $selectedSpecialite
        ]);
    }
    
    
    /**
     * Book appointment page - confirmation page with doctor details
     */
    public function bookRendezVous() {
        $medecinId = $_GET['medecin'] ?? null;
        
        if (!$medecinId) {
            redirect('/rendezvous/new');
            return;
        }
        
        $medecin = $this->medecinModel->getById($medecinId);
        
        if (!$medecin) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Médecin introuvable.'];
            redirect('/rendezvous/new');
            return;
        }

        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        $familyMembers = $this->patientModel->getFamilyMembers($patient['id']);
        
        view('patient/rendezvous_book', [
            'medecin' => $medecin,
            'patient' => $patient,
            'familyMembers' => $familyMembers
        ]);
    }
    
    /**
     * Appointment confirmation page
     */
    public function confirmationRendezVous() {
        if (!isset($_SESSION['appointment_confirmation'])) {
            redirect('/dashboard/patient');
            return;
        }
        
        $appointment = $_SESSION['appointment_confirmation'];
        unset($_SESSION['appointment_confirmation']); // Clear after reading
        
        view('patient/rendezvous_confirmation', [
            'appointment' => $appointment
        ]);
    }

    public function history() {
        $userId = getUserId();
        $patient = $this->patientModel->getByUserId($userId);
        
        // Fetch ALL past appointments
        $stmt = $this->db->prepare("
            SELECT r.*, m.specialite, u.nom, u.prenom
            FROM rendezvous r 
            JOIN medecins m ON r.id_medecin = m.id 
            JOIN users u ON m.id_user = u.id 
            WHERE r.id_patient = ? AND (r.date_rdv < CURDATE() OR (r.date_rdv = CURDATE() AND r.heure_rdv < CURTIME()))
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC
        ");
        $stmt->execute([$patient['id']]);
        $appointments = $stmt->fetchAll();

        view('patient/history', ['appointments' => $appointments]);
    }



    public function notifications() {
        $userId = getUserId();
        
        // 1. Unread Messages
        $stmt = $this->db->prepare("
            SELECT m.*, u.nom, u.prenom, u.avatar_url 
            FROM messages m 
            JOIN users u ON m.sender_user_id = u.id 
            WHERE m.receiver_user_id = ? AND m.read_at IS NULL
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([$userId]);
        $messages = $stmt->fetchAll();

        // 2. Today's Appointments
        $patient = $this->patientModel->getByUserId($userId);
        $appointments = [];
        if ($patient) {
            $stmt = $this->db->prepare("
                SELECT r.*, m.specialite, u.nom, u.prenom 
                FROM rendezvous r 
                JOIN medecins m ON r.id_medecin = m.id 
                JOIN users u ON m.id_user = u.id 
                WHERE r.id_patient = ? AND r.date_rdv = CURDATE() AND r.statut = 'confirme'
                ORDER BY r.heure_rdv ASC
            ");
            $stmt->execute([$patient['id']]);
            $appointments = $stmt->fetchAll();
        }

        view('patient/notifications', [
            'messages' => $messages,
            'appointments' => $appointments
        ]);
    }
    
    public function settings() {
        $userId = getUserId();
        // Consents
        $consents = $this->consentModel->getAll($userId);
        
        view('patient/settings', [
            'consents' => $consents
        ]);
        // Flash handled by view/layout
    }

    public function profile() {
        $data = $this->getProfile();
        $flash = getFlashMessage();
        $message = $flash ? $flash['message'] : null;
        $success = $flash ? ($flash['type'] === 'success') : false;

        view('patient/profile', [
            'patient' => $data['patient'],
            'medicalInfo' => $data['medical_info'],
            'consents' => $data['consents'],
            'message' => $message,
            'success' => $success
        ]);
    }
}

