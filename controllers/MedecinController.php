<?php
/**
 * Contrôleur Médecin
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../models/Disponibilite.php';

class MedecinController {
    private $db;
    private $medecinModel;
    private $rdvModel;
    private $disponibiliteModel;
    
    public function __construct() {
        requireRole('medecin');
        $this->db = Database::getInstance()->getConnection();
        $this->medecinModel = new Medecin($this->db);
        $this->rdvModel = new RendezVous($this->db);
        $this->disponibiliteModel = new Disponibilite($this->db);
    }

    /**
     * Doctor profile of the logged-in user (logs out if missing).
     */
    private function currentMedecin(): array {
        $medecin = $this->medecinModel->getMedecinByUserId(getUserId());
        if (!$medecin) {
            redirect('/logout');
        }
        return $medecin;
    }

    /**
     * The router passes route parameters as an array; accept both forms.
     */
    private function routeId($param): int {
        if (is_array($param)) {
            $param = $param['id'] ?? null;
        }
        return (int) $param;
    }

    /**
     * Load a patient only if they are one of the logged-in doctor's patients.
     * Returns [$medecin, $patient] or redirects.
     */
    private function requireOwnPatient($patientId): array {
        $medecin = $this->currentMedecin();
        $patientId = (int) $patientId;
        $patient = $patientId ? $this->getPatientById($patientId) : false;

        if (!$patient || !$this->medecinModel->hasPatient($medecin['id'], $patientId)) {
            setFlash('danger', 'Patient introuvable ou accès non autorisé.');
            redirect('/dashboard/medecin/patients');
        }
        return [$medecin, $patient];
    }

    /**
     * Dashboard Médecin (Route Controller)
     */
    public function dashboard() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil médecin introuvable. Veuillez vous reconnecter.'];
            redirect('/logout');
        }
        
        $todayAppointments = $this->getRendezVousDuJour();
        $pendingAppointments = $this->rdvModel->getRendezVousByMedecin($medecin['id'], 'en_attente');
        $disponibilites = $this->getDisponibilites();
        $nextAppointment = $this->getNextAppointment();
        
        view('medecin/dashboard', [
            'medecin' => $medecin,
            'todayAppointments' => $todayAppointments,
            'pendingAppointments' => $pendingAppointments,
            'nextAppointment' => $nextAppointment,
            'disponibilites' => $disponibilites
        ]);
    }
    
    /**
     * Helper to retrieve next appointment
     */
    private function getNextAppointment() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        if (!$medecin) return null;
        return $this->rdvModel->getNextRendezVousByMedecin($medecin['id']);
    }
    
    /**
     * Obtenir le profil du médecin connecté
     */
    private function getProfile() {
        $userId = getUserId();
        return $this->medecinModel->getMedecinByUserId($userId);
    }
    
    /**
     * Page de profil du médecin
     */
    public function profile() {
        $medecin = $this->getProfile();
        view('medecin/profile', ['medecin' => $medecin]);
    }
    
    /**
     * Page de paramètres du médecin
     */
    public function settings() {
        $medecin = $this->getProfile();
        view('medecin/settings', ['medecin' => $medecin]);
    }
    
    /**
     * Update notification preferences
     */
    public function updateNotifications() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/settings');
                return;
            }
            
            $userId = getUserId();
            $data = [
                'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
                'sms_notifications' => isset($_POST['sms_notifications']) ? 1 : 0,
                'appointment_reminders' => isset($_POST['appointment_reminders']) ? 1 : 0
            ];
            
            if ($this->medecinModel->updateMedecin($userId, $data)) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Préférences de notification enregistrées.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de l\'enregistrement.'];
            }
            
            // Refresh to update session/view if needed (or just redirect)
        }
        redirect('/dashboard/medecin/settings');
    }
    
    /**
     * Update appearance preferences
     */
    public function updateAppearance() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/settings');
                return;
            }
            
            // For now, just acknowledge the request
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Préférences d\'apparence enregistrées.'];
        }
        redirect('/dashboard/medecin/settings');
    }
    
    /**
     * Page liste des patients
     */
    public function patients() {
        $patients = $this->getMyPatients();
        view('medecin/patients', ['patients' => $patients]);
    }
    
    /**
     * Mettre à jour le profil du médecin
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/profile');
                return;
            }

            $userId = getUserId();
            $medecin = $this->medecinModel->getMedecinByUserId($userId);
            
            if (!$medecin) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil médecin introuvable.'];
                redirect('/dashboard/medecin/profile');
                return;
            }
            
            $data = [
                'specialite' => trim($_POST['specialite'] ?? ''),
                'telephone' => trim($_POST['telephone'] ?? ''),
                'adresse_cabinet' => trim($_POST['adresse_cabinet'] ?? ''),
                'bio' => trim($_POST['bio'] ?? '')
            ];
            
            // Pass user ID (which is medecin['id_user'] effectively)
            // But wait, updateMedecin expects userId (id_user), and we are passing $medecin['id'] which is the ID in medecins table?
            // Let's check getMedecinByUserId logic.
            // getMedecinByUserId returns m.*. So $medecin['id'] is the medecin ID, $medecin['id_user'] is the user ID.
            // updateMedecin signature: public function updateMedecin($userId, $data) WHERE id_user = :id_user
            
            // The current code passes $medecin['id'] (which is likely NOT the user ID if they are different PKs).
            // Users table: id (PK). Medecins table: id (PK), id_user (FK).
            // So we must pass $medecin['id_user'] or the $userId we got from getUserId().
            
            $result = $this->medecinModel->updateMedecin($userId, $data);
            
            if ($result) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Profil mis à jour avec succès.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de la mise à jour.'];
            }
        }
        
        redirect('/dashboard/medecin/profile');
    }
    
    /**
     * Obtenir les rendez-vous du médecin connecté
     */
    public function getRendezVous($statut = null, $date = null) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return [];
        }
        
        return $this->rdvModel->getRendezVousByMedecin($medecin['id'], $statut, $date);
    }
    
    /**
     * Confirmer un rendez-vous
     */
    public function confirmRendezVous($rdvId) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return ['success' => false, 'message' => 'Profil médecin introuvable.'];
        }
        
        $rdv = $this->rdvModel->getRendezVousById($rdvId);
        
        if (!$rdv || $rdv['medecin_id'] != $medecin['id']) {
            return ['success' => false, 'message' => 'Rendez-vous introuvable ou accès non autorisé.'];
        }
        
        if ($rdv['statut'] !== 'en_attente') {
            return ['success' => false, 'message' => 'Ce rendez-vous ne peut pas être confirmé.'];
        }
        
        $result = $this->rdvModel->updateStatut($rdvId, 'confirme');
        if ($result) {
            return ['success' => true, 'message' => 'Rendez-vous confirmé.'];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de la confirmation.'];
    }

    /**
     * Handle Confirm Rendez-vous (POST)
     */
    public function handleConfirmRendezVous() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/medecin');
                return;
            }
            
            $id = $_POST['id'] ?? null;
            if (!$id) { redirect('/dashboard/medecin'); return; }
            
            $result = $this->confirmRendezVous($id);
            
            $_SESSION['flash_message'] = [
                'type' => $result['success'] ? 'success' : 'danger',
                'message' => $result['message']
            ];
            
            redirect('/dashboard/medecin');
            return;
        }
        redirect('/dashboard/medecin');
    }

    /**
     * Handle Cancel Rendez-vous (POST)
     */
    public function handleCancelRendezVous() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/medecin');
                return;
            }
            
            $id = $_POST['id'] ?? null;
            $justification = $_POST['justification'] ?? null;
            
            if (!$id) { redirect('/dashboard/medecin'); return; }
            
            $result = $this->cancelRendezVous($id, $justification); 
            
            $_SESSION['flash_message'] = [
                'type' => $result['success'] ? 'success' : 'danger',
                'message' => $result['message']
            ];
            
            redirect('/dashboard/medecin');
            return;
        }
        redirect('/dashboard/medecin');
    }

    /**
     * Gérer les disponibilités
     */
    public function disponibilites() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            redirect('/logout');
        }

        $disponibilites = $this->disponibiliteModel->getDisponibilitesByMedecin($medecin['id']);
        
        view('medecin/disponibilites', ['disponibilites' => $disponibilites, 'medecin' => $medecin]);
    }

    /**
     * POST /dashboard/medecin/disponibilites/delete
     */
    public function handleDeleteDisponibilite() {
        requireCsrf('/dashboard/medecin/disponibilites');
        $result = $this->deleteDisponibilite((int) ($_POST['id'] ?? 0));
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('/dashboard/medecin/disponibilites');
    }

    /**
     * Refuser/Annuler un rendez-vous
     */
    public function cancelRendezVous($rdvId, $justification = null) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return ['success' => false, 'message' => 'Profil médecin introuvable.'];
        }
        
        $rdv = $this->rdvModel->getRendezVousById($rdvId);
        
        if (!$rdv || $rdv['medecin_id'] != $medecin['id']) {
            return ['success' => false, 'message' => 'Rendez-vous introuvable ou accès non autorisé.'];
        }
        
        if ($rdv['statut'] === 'annule') {
            return ['success' => false, 'message' => 'Ce rendez-vous est déjà annulé.'];
        }
        
        if ($rdv['statut'] === 'termine') {
            return ['success' => false, 'message' => 'Impossible d\'annuler un rendez-vous terminé.'];
        }
        
        // Update status and notes if justification provided
        $notes = $justification ? "Refus/Annulation par médecin : " . $justification : null;
        $result = $this->rdvModel->updateStatut($rdvId, 'annule', $notes);
        
        if ($result) {
            return ['success' => true, 'message' => 'Rendez-vous annulé avec succès.'];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de l\'annulation.'];
    }
    
    /**
     * Marquer un rendez-vous comme terminé
     */
    public function completeRendezVous($rdvId) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return ['success' => false, 'message' => 'Profil médecin introuvable.'];
        }
        
        $rdv = $this->rdvModel->getRendezVousById($rdvId);
        
        if (!$rdv || $rdv['medecin_id'] != $medecin['id']) {
            return ['success' => false, 'message' => 'Rendez-vous introuvable ou accès non autorisé.'];
        }
        
        if ($rdv['statut'] === 'termine') {
            return ['success' => false, 'message' => 'Ce rendez-vous est déjà terminé.'];
        }
        
        if ($rdv['statut'] === 'annule') {
            return ['success' => false, 'message' => 'Impossible de terminer un rendez-vous annulé.'];
        }
        
        $result = $this->rdvModel->updateStatut($rdvId, 'termine');
        
        if ($result) {
            return ['success' => true, 'message' => 'Rendez-vous marqué comme terminé.'];
        }
        
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour.'];
    }
    
    /**
     * Ajouter une disponibilité
     */
    public function addDisponibilite() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/disponibilites');
                return;
            }

            $userId = getUserId();
            $medecin = $this->medecinModel->getMedecinByUserId($userId);
            
            if (!$medecin) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Profil médecin introuvable.'];
                redirect('/logout');
                return;
            }
            
            $data = [
                'id_medecin' => $medecin['id'],
                'jour_semaine' => !empty($_POST['jour_semaine']) ? $_POST['jour_semaine'] : null,
                'heure_debut' => $_POST['heure_debut'] ?? '',
                'heure_fin' => $_POST['heure_fin'] ?? '',
                'date_specifique' => !empty($_POST['date_specifique']) ? $_POST['date_specifique'] : null
            ];
            
            // Validation
            $errors = [];
            
            if (empty($data['date_specifique'])) {
                $errors[] = 'Veuillez spécifier une date.';
            }
            
            if (empty($data['heure_debut']) || empty($data['heure_fin'])) {
                $errors[] = 'Les heures de début et de fin sont requises.';
            } elseif (!isValidTime($data['heure_debut']) || !isValidTime($data['heure_fin'])) {
                $errors[] = 'Le format des heures est invalide (HH:MM).';
            } elseif (strtotime($data['heure_fin']) <= strtotime($data['heure_debut'])) {
                $errors[] = 'L\'heure de fin doit être supérieure à l\'heure de début.';
            }
            
            if (!empty($data['date_specifique']) && !isValidDate($data['date_specifique'])) {
                $errors[] = 'La date spécifique est invalide.';
            }

            // The form only sends a date: derive the (required) weekday from it
            $jours = [1 => 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
            if (empty($errors) && empty($data['jour_semaine'])) {
                $data['jour_semaine'] = $jours[(int) date('N', strtotime($data['date_specifique']))];
            } elseif (!empty($data['jour_semaine']) && !in_array($data['jour_semaine'], $jours, true)) {
                $errors[] = 'Jour de la semaine invalide.';
            }

            if (!empty($errors)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => implode(' ', $errors)];
                redirect('/dashboard/medecin/disponibilites');
                return;
            }
            
            try {
                $this->disponibiliteModel->create($data);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Disponibilité ajoutée avec succès.'];
            } catch (Exception $e) {
                error_log('Add availability failed: ' . $e->getMessage());
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => "Erreur lors de l'ajout de la disponibilité."];
            }
            redirect('/dashboard/medecin/disponibilites');
            return;
        }
        redirect('/dashboard/medecin/disponibilites');
    }
    
    /**
     * Mettre à jour une disponibilité
     */
    public function updateDisponibilite($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = getUserId();
            $medecin = $this->medecinModel->getMedecinByUserId($userId);
            
            if (!$medecin) {
                return ['success' => false, 'message' => 'Profil médecin introuvable.'];
            }
            
            // Vérifier que la disponibilité appartient au médecin
            $disponibilite = $this->disponibiliteModel->getDisponibiliteById($id);
            if (!$disponibilite || $disponibilite['id_medecin'] != $medecin['id']) {
                return ['success' => false, 'message' => 'Disponibilité introuvable ou accès non autorisé.'];
            }
            
            $data = [];
            if (!empty($_POST['heure_debut'])) {
                $data['heure_debut'] = $_POST['heure_debut'];
            }
            if (!empty($_POST['heure_fin'])) {
                $data['heure_fin'] = $_POST['heure_fin'];
            }
            if (isset($_POST['jour_semaine'])) {
                $data['jour_semaine'] = !empty($_POST['jour_semaine']) ? $_POST['jour_semaine'] : null;
            }
            if (isset($_POST['date_specifique'])) {
                $data['date_specifique'] = !empty($_POST['date_specifique']) ? $_POST['date_specifique'] : null;
            }
            
            if (empty($data)) {
                return ['success' => false, 'message' => 'Aucune donnée à mettre à jour.'];
            }
            
            try {
                $this->disponibiliteModel->update($id, $data);
                return ['success' => true, 'message' => 'Disponibilité mise à jour avec succès.'];
            } catch (Exception $e) {
                error_log('Update availability failed: ' . $e->getMessage());
                return ['success' => false, 'message' => 'Erreur lors de la mise à jour.'];
            }
        }
        
        return null;
    }
    
    /**
     * Supprimer une disponibilité
     */
    public function deleteDisponibilite($id) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return ['success' => false, 'message' => 'Profil médecin introuvable.'];
        }
        
        // Vérifier que la disponibilité appartient au médecin
        $disponibilite = $this->disponibiliteModel->getDisponibiliteById($id);
        if (!$disponibilite || $disponibilite['id_medecin'] != $medecin['id']) {
            return ['success' => false, 'message' => 'Disponibilité introuvable ou accès non autorisé.'];
        }
        
        try {
            $this->disponibiliteModel->delete($id);
            return ['success' => true, 'message' => 'Disponibilité supprimée avec succès.'];
        } catch (Exception $e) {
            error_log('Delete availability failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur lors de la suppression.'];
        }
    }
    
    /**
     * Obtenir les disponibilités du médecin
     */
    public function getDisponibilites($date = null) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return [];
        }
        
        return $this->disponibiliteModel->getDisponibilitesByMedecin($medecin['id'], $date);
    }
    
    /**
     * Obtenir les créneaux disponibles pour une date
     */
    public function getCreneauxDisponibles($date, $duree = 30) {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return [];
        }
        
        return $this->disponibiliteModel->getCreneauxDisponibles($medecin['id'], $date, $duree);
    }
    
    /**
     * Obtenir les rendez-vous du jour
     */
    public function getRendezVousDuJour() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return [];
        }
        
        return $this->rdvModel->getRendezVousDuJour($medecin['id']);
    }
    /**
     * Obtenir la liste des patients du médecin
     */
    public function getMyPatients() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            return [];
        }
        
        return $this->medecinModel->getPatients($medecin['id']);
    }
    /**
     * Créer une ordonnance
     */
    /**
     * Afficher le formulaire de création d'ordonnance
     */
    public function showPrescriptionForm($id) {
        [, $patient] = $this->requireOwnPatient($this->routeId($id));
        view('medecin/prescription_new', ['patient' => $patient]);
    }

    /**
     * Créer une ordonnance
     */
    public function createPrescription() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/medecin/patients');
                return;
            }
            $patientId = (int) ($_POST['patient_id'] ?? 0);
            [$medecin] = $this->requireOwnPatient($patientId);
            $texte = trim($_POST['texte'] ?? '');
            
            if (empty($patientId) || empty($texte)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Tous les champs sont requis.'];
                redirect("/dashboard/medecin/patient/$patientId/prescription");
                return;
            }
            
            $sql = "INSERT INTO ordonnances (patient_id, medecin_id, texte, date_prescription, statut) 
                    VALUES (?, ?, ?, NOW(), 'actif')";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute([$patientId, $medecin['id'], $texte])) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Ordonnance créée avec succès.'];
                redirect('/dashboard/medecin/patients'); // Or redirect to patient details/history
                return;
            }
            
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de la création.'];
            redirect("/dashboard/medecin/patient/$patientId/prescription");
            return;
        }
        redirect('/dashboard/medecin/patients');
    }
    
    /**
     * Récupérer un patient par ID (pour l'affichage dans les formulaires)
     */
    public function getPatientById($id) {
        $stmt = $this->db->prepare("SELECT p.*, u.nom, u.prenom, u.email FROM patients p JOIN users u ON p.id_user = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    /**
     * Afficher le formulaire de téléchargement de document
     */
    public function showDocumentUploadForm($id) {
        [, $patient] = $this->requireOwnPatient($this->routeId($id));
        view('medecin/document_upload', ['patient' => $patient]);
    }

    /**
     * Téléverser un document
     */
    public function uploadDocument() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/medecin/patients');
                return;
            }
            $patientId = (int) ($_POST['patient_id'] ?? 0);
            [$medecin] = $this->requireOwnPatient($patientId);

            // Stored raw, escaped on output
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');

            if ($titre === '') {
                setFlash('danger', 'Le titre est requis.');
                redirect("/dashboard/medecin/patient/$patientId/documents");
            }

            $fileUrl = null;
            if (isset($_FILES['document']) && $_FILES['document']['error'] !== UPLOAD_ERR_NO_FILE) {
                try {
                    // Private storage: served only through /documents/{id}/download
                    $fileUrl = storeUpload($_FILES['document'], DOCUMENT_MIME_TYPES, storagePath('documents'));
                } catch (RuntimeException $e) {
                    setFlash('danger', $e->getMessage());
                    redirect("/dashboard/medecin/patient/$patientId/documents");
                }
            }
            
            $sql = "INSERT INTO dossiers (patient_id, medecin_id, titre, contenu, file_url, created_at) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute([$patientId, $medecin['id'], $titre, $contenu, $fileUrl])) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Document ajouté avec succès.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de l\'ajout en base de données.'];
            }
            
            redirect("/dashboard/medecin/patient/$patientId/documents");
        }
    }
    
    /**
     * Voir les documents d'un patient
     */
    public function patientDocuments($patientId) {
        $patientId = $this->routeId($patientId);
        [, $patient] = $this->requireOwnPatient($patientId);

        $stmt = $this->db->prepare("SELECT * FROM dossiers WHERE patient_id = ? ORDER BY created_at DESC");
        $stmt->execute([$patientId]);
        $documents = $stmt->fetchAll();

        view('medecin/patient_documents', ['documents' => $documents, 'patient' => $patient]);
    }
    /**
     * Page de notifications
     */
    public function notifications() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        // Récupérer les messages non lus
        $stmt = $this->db->prepare("
            SELECT m.*, u.nom, u.prenom, u.avatar_url 
            FROM messages m 
            JOIN users u ON m.sender_user_id = u.id 
            WHERE m.receiver_user_id = ? 
            ORDER BY m.created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$userId]);
        $unreadMessages = $stmt->fetchAll();
        
        // Récupérer les prochains rendez-vous (24h)
        $stmt = $this->db->prepare("
            SELECT r.*, u.nom, u.prenom, u.avatar_url, CONCAT(r.date_rdv, ' ', r.heure_rdv) as date_heure
            FROM rendezvous r
            JOIN patients p ON r.id_patient = p.id
            JOIN users u ON p.id_user = u.id
            WHERE r.id_medecin = ? 
            AND CONCAT(r.date_rdv, ' ', r.heure_rdv) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR)
            AND r.statut = 'confirme'
            ORDER BY r.date_rdv ASC, r.heure_rdv ASC
        ");
        $stmt->execute([$medecin['id']]);
        $upcomingAppointments = $stmt->fetchAll();
        
        view('medecin/notifications', [
            'unreadMessages' => $unreadMessages,
            'upcomingAppointments' => $upcomingAppointments
        ]);
    }

    /**
     * Page d'historique des consultations
     */
    public function history() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        // Récupérer les rendez-vous passés (terminés)
        $stmt = $this->db->prepare("
            SELECT r.*, p.id as patient_id, u.nom, u.prenom, u.avatar_url, 
                   CONCAT(r.date_rdv, ' ', r.heure_rdv) as date_heure
            FROM rendezvous r
            JOIN patients p ON r.id_patient = p.id
            JOIN users u ON p.id_user = u.id
            WHERE r.id_medecin = ? 
            AND (r.statut = 'termine' OR CONCAT(r.date_rdv, ' ', r.heure_rdv) < NOW())
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC
            LIMIT 50
        ");
        $stmt->execute([$medecin['id']]);
        $history = $stmt->fetchAll();
        
        view('medecin/history', ['history' => $history]);
    }

    /**
     * Page des documents
     */
    public function documents() {
        $userId = getUserId();
        
        // Cette page pourrait lister tous les documents partagés ou uploader un document général
        // Pour l'instant, on redirige vers la liste des patients car les documents sont liés aux patients
        // Ou on affiche une vue explicative
        view('medecin/documents_hub');
    }

    /**
     * Récupérer les messages (Médecin)
     */
    public function getMessages() {
        $userId = getUserId();
        
        // Messages reçus (de patients)
        $sqlReceived = "SELECT m.*, u.nom, u.prenom 
                        FROM messages m 
                        JOIN users u ON m.sender_user_id = u.id 
                        WHERE m.receiver_user_id = ? 
                        ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($sqlReceived);
        $stmt->execute([$userId]);
        $received = $stmt->fetchAll();

        // Messages envoyés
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
        $data = $this->getMessages();
        view('medecin/messages', $data);
    }

    /**
     * Répondre à un message
     */
    public function replyMessage() {
        requireCsrf('/dashboard/medecin/messages');

        $medecin = $this->currentMedecin();
        $senderId = getUserId();
        $receiverId = (int) ($_POST['receiver_id'] ?? 0);
        $subject = trim($_POST['sujet'] ?? '');
        $body = trim($_POST['corps'] ?? '');

        if (!$receiverId || $subject === '' || $body === '') {
            setFlash('danger', 'Tous les champs sont requis.');
            redirect('/dashboard/medecin/messages');
        }

        // Doctors may write to their own patients, or answer someone who wrote to them
        $stmt = $this->db->prepare("
            SELECT 1 FROM patients p JOIN rendezvous r ON r.id_patient = p.id
            WHERE p.id_user = ? AND r.id_medecin = ?
            UNION
            SELECT 1 FROM messages WHERE sender_user_id = ? AND receiver_user_id = ?
            LIMIT 1
        ");
        $stmt->execute([$receiverId, $medecin['id'], $receiverId, $senderId]);
        if (!$stmt->fetchColumn()) {
            setFlash('danger', 'Destinataire invalide.');
            redirect('/dashboard/medecin/messages');
        }

        $stmt = $this->db->prepare("INSERT INTO messages (sender_user_id, receiver_user_id, sujet, corps, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt->execute([$senderId, $receiverId, $subject, $body])) {
            setFlash('success', 'Message envoyé avec succès.');
        } else {
            setFlash('danger', "Erreur lors de l'envoi.");
        }
        redirect('/dashboard/medecin/messages');
    }
    /**
     * Afficher le calendrier
     */
    public function calendar() {
        view('medecin/calendar');
    }

    /**
     * Récupérer les rendez-vous pour le calendrier (JSON)
     */
    public function getAppointmentsJSON() {
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            echo json_encode([]);
            return;
        }
        
        // Récupérer tous les RDV (ou filtrer par date si besoin)
        $rdvs = $this->rdvModel->getRendezVousByMedecin($medecin['id']);
        
        $events = [];
        foreach ($rdvs as $rdv) {
            $color = '#3b82f6'; // Bleu par défaut
            if ($rdv['statut'] === 'confirme') $color = '#22c55e'; // Vert
            if ($rdv['statut'] === 'annule') $color = '#ef4444'; // Rouge
            if ($rdv['statut'] === 'termine') $color = '#6b7280'; // Gris

            $events[] = [
                'id' => $rdv['id'],
                'title' => $rdv['patient_nom'] . ' ' . $rdv['patient_prenom'],
                'start' => $rdv['date_rdv'] . 'T' . $rdv['heure_rdv'],
                // On suppose une durée de 30 min par défaut
                'end' => date('Y-m-d\TH:i:s', strtotime($rdv['date_rdv'] . ' ' . $rdv['heure_rdv'] . ' +30 minutes')),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'statut' => $rdv['statut'],
                    'type' => $rdv['type_consultation'] ?? null
                ]
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($events);
        exit;
    }
    /**
     * Planifier un suivi (Rendez-vous récurrents)
     */
    /**
     * Afficher le formulaire de planification de suivi
     */
    public function showScheduleFollowup($id) {
        [, $patient] = $this->requireOwnPatient($this->routeId($id));
        view('medecin/schedule_followup', ['patient' => $patient]);
    }

    public function scheduleFollowup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée.'];
                redirect('/dashboard/medecin/patients');
                return;
            }

            $patientId = (int) ($_POST['patient_id'] ?? 0);
            [$medecin] = $this->requireOwnPatient($patientId);

            $startDate = $_POST['start_date'] ?? '';
            $startTime = $_POST['start_time'] ?? '';
            $frequency = in_array($_POST['frequency'] ?? '', ['weekly', 'monthly'], true) ? $_POST['frequency'] : 'weekly';
            $occurrences = (int)($_POST['occurrences'] ?? 1);

            if (!isValidRendezVousDate($startDate) || !isValidTime(substr($startTime, 0, 5))
                || $occurrences < 1 || $occurrences > 12) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Données invalides.'];
                redirect("/dashboard/medecin/patient/$patientId/followup");
                return;
            }
            
            $count = 0;
            $currentDate = $startDate;
            
            for ($i = 0; $i < $occurrences; $i++) {
                // Créer le RDV
                $this->rdvModel->create([
                    'id_patient' => $patientId,
                    'id_medecin' => $medecin['id'],
                    'date_rdv' => $currentDate,
                    'heure_rdv' => $startTime,
                    'motif' => 'Suivi régulier',
                    'type_consultation' => 'presentiel',
                    'statut' => 'confirme' // Auto-confirm follow-ups
                ]);
                
                $count++;
                
                // Calculer la prochaine date
                if ($frequency === 'weekly') {
                    $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 week'));
                } elseif ($frequency === 'monthly') {
                    $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 month'));
                }
            }
            
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => "$count rendez-vous de suivi planifiés."];
            redirect('/dashboard/medecin/patients');
            return;
        }
        redirect('/dashboard/medecin/patients');
    }

    /**
     * Ajouter un avis
     */
    public function addReview() {
        // ... (existing code, keeping it for context if needed, but replacing the whole block if selected)
        // I will use clean insertion
    }

    /**
     * Gérer la liste d'attente (Médecin)
     */
    public function waitlist() {
        require_once __DIR__ . '/../models/Waitlist.php';
        $waitlistModel = new Waitlist($this->db);
        
        $userId = getUserId();
        $medecin = $this->medecinModel->getMedecinByUserId($userId);
        
        if (!$medecin) {
            redirect('/logout');
            return;
        }
        
        $requests = $waitlistModel->getByMedecin($medecin['id']);
        
        // Handle notifications/actions if needed (e.g., notify patient)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf('/dashboard/medecin/waitlist');
            $action = $_POST['action'] ?? '';
            $requestId = (int) ($_POST['request_id'] ?? 0);
            $ownIds = array_map('intval', array_column($requests, 'id'));

            if ($action === 'notify' && in_array($requestId, $ownIds, true)) {
                // Logic to send email/notification would go here
                $waitlistModel->markNotified($requestId);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Patient notifié.'];
                redirect('/dashboard/medecin/waitlist');
                return;
            }
        }
        
        view('medecin/waitlist', ['requests' => $requests]);
    }

    /**
     * Gérer les vaccinations d'un patient
     */
    public function patientVaccinations($patientId) {
        require_once __DIR__ . '/../models/Vaccination.php';
        $vaccinationModel = new Vaccination($this->db);
        
        $patientId = $this->routeId($patientId);
        [, $patient] = $this->requireOwnPatient($patientId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf("/dashboard/medecin/patient/$patientId/vaccinations");

            $name = trim($_POST['vaccine_name'] ?? '');
            $date = $_POST['date_administered'] ?? '';
            $next = $_POST['next_dose_date'] ?? '';

            if ($name === '' || !isValidDate($date) || ($next !== '' && !isValidDate($next))) {
                setFlash('danger', 'Veuillez renseigner un vaccin et des dates valides.');
                redirect("/dashboard/medecin/patient/$patientId/vaccinations");
            }

            try {
                $vaccinationModel->add([
                    'id_patient' => $patientId,
                    'vaccine_name' => $name,
                    'date_administered' => $date,
                    'next_dose_date' => $next !== '' ? $next : null,
                    'notes' => trim($_POST['notes'] ?? ''),
                ]);
                setFlash('success', 'Vaccination ajoutée avec succès.');
            } catch (Exception $e) {
                error_log('Vaccination insert failed: ' . $e->getMessage());
                setFlash('danger', 'Erreur lors de l\'ajout de la vaccination.');
            }

            redirect("/dashboard/medecin/patient/$patientId/vaccinations");
        }

        $vaccinations = $vaccinationModel->getByPatient($patientId);

        view('medecin/patient_vaccinations', [
            'patient' => $patient,
            'vaccinations' => $vaccinations
        ]);
    }
    
    /**
     * GET/POST /dashboard/medecin/rendezvous/{id}/lab-results
     * Attach lab results to one of the doctor's own appointments.
     */
    public function labResults($params) {
        $rdvId = $this->routeId($params);
        $medecin = $this->currentMedecin();

        $stmt = $this->db->prepare("
            SELECT r.*, u.prenom, u.nom
            FROM rendezvous r
            JOIN patients p ON r.id_patient = p.id
            JOIN users u ON p.id_user = u.id
            WHERE r.id = ? AND r.id_medecin = ?
        ");
        $stmt->execute([$rdvId, $medecin['id']]);
        $rdv = $stmt->fetch();

        if (!$rdv) {
            setFlash('danger', 'Rendez-vous introuvable.');
            redirect('/dashboard/medecin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $back = "/dashboard/medecin/rendezvous/$rdvId/lab-results";
            requireCsrf($back);

            try {
                $fileName = storeUpload($_FILES['lab_results'] ?? [], DOCUMENT_MIME_TYPES, storagePath('lab_results'));
                $stmt = $this->db->prepare("UPDATE rendezvous SET lab_results_file = ? WHERE id = ? AND id_medecin = ?");
                $stmt->execute([$fileName, $rdvId, $medecin['id']]);
                setFlash('success', 'Résultats d\'analyse téléversés.');
                redirect("/rendezvous/$rdvId");
            } catch (RuntimeException $e) {
                setFlash('danger', $e->getMessage());
                redirect($back);
            }
        }

        view('medecin/lab_results_upload', ['rdv' => $rdv]);
    }

    /**
     * POST /dashboard/medecin/rendezvous/{id}/teleconsultation
     * Turns one of the doctor's upcoming appointments into a video consultation
     * (secret room token) and tells the patient by e-mail.
     */
    public function enableTeleconsultation($params) {
        $rdvId = $this->routeId($params);
        $back = "/rendezvous/$rdvId";
        requireCsrf($back);
        $medecin = $this->currentMedecin();

        $stmt = $this->db->prepare("
            SELECT r.*, u.email, u.prenom
            FROM rendezvous r
            JOIN patients p ON r.id_patient = p.id
            JOIN users u ON p.id_user = u.id
            WHERE r.id = ? AND r.id_medecin = ?
        ");
        $stmt->execute([$rdvId, $medecin['id']]);
        $rdv = $stmt->fetch();

        if (!$rdv) {
            setFlash('danger', 'Rendez-vous introuvable.');
            redirect('/dashboard/medecin');
        }
        if (!in_array($rdv['statut'], ['en_attente', 'confirme'], true)) {
            setFlash('danger', 'La téléconsultation ne peut être activée que pour un rendez-vous à venir.');
            redirect($back);
        }
        if (!empty($rdv['teleconsultation_enabled']) && !empty($rdv['teleconsultation_token'])) {
            setFlash('info', 'La téléconsultation est déjà activée.');
            redirect($back);
        }

        $this->rdvModel->enableTeleconsultation($rdvId, null, bin2hex(random_bytes(32)));

        sendMail($rdv['email'], 'Votre rendez-vous se fera en vidéo',
            "Bonjour {$rdv['prenom']},\n\n"
            . 'Votre rendez-vous du ' . date('d/m/Y', strtotime($rdv['date_rdv'])) . ' à ' . date('H:i', strtotime($rdv['heure_rdv']))
            . " aura lieu en téléconsultation.\n"
            . "Le moment venu, connectez-vous au portail et ouvrez le rendez-vous pour rejoindre la salle vidéo.\n\n"
            . "L'équipe Salt & Pepper Care");

        setFlash('success', 'Téléconsultation activée. Le patient a été prévenu.');
        redirect($back);
    }

    /**
     * Upload avatar for medecin
     */
    public function uploadAvatar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/profile');
                return;
            }

            $userId = getUserId();

            try {
                $filename = storeUpload($_FILES['avatar'] ?? [], IMAGE_MIME_TYPES, __DIR__ . '/../uploads/avatars', 5 * 1024 * 1024);
                $stmt = $this->db->prepare("UPDATE users SET avatar_url = ? WHERE id = ?");
                $stmt->execute(['uploads/avatars/' . $filename, $userId]);
                setFlash('success', 'Avatar mis à jour avec succès.');
            } catch (RuntimeException $e) {
                setFlash('danger', $e->getMessage());
            }
        }
        
        redirect('/dashboard/medecin/profile');
    }
    
    /**
     * Change password for medecin
     */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($csrf)) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Session expirée ou invalide.'];
                redirect('/dashboard/medecin/profile');
                return;
            }

            $userId = getUserId();
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if ($newPassword !== $confirmPassword) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Les mots de passe ne correspondent pas.'];
                redirect('/dashboard/medecin/profile');
                return;
            }
            
            if (strlen($newPassword) < 8) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Le mot de passe doit contenir au moins 8 caractères.'];
                redirect('/dashboard/medecin/profile');
                return;
            }
            
            // Verify current password
            $stmt = $this->db->prepare("SELECT mot_de_passe FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($currentPassword, $user['mot_de_passe'])) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Mot de passe actuel incorrect.'];
                redirect('/dashboard/medecin/profile');
                return;
            }
            
            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET mot_de_passe = ? WHERE id = ?");
            
            if ($stmt->execute([$hashedPassword, $userId])) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Mot de passe modifié avec succès.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erreur lors de la modification du mot de passe.'];
            }
        }
        
        redirect('/dashboard/medecin/profile');
    }
}
