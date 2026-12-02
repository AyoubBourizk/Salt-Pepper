<?php
/**
 * Contrôleur Rendez-vous : page de détail (patient et médecin) et salle de téléconsultation.
 */

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../models/Review.php';

class RendezVousController {
    private $db;
    private $rdvModel;

    public function __construct() {
        if (!isLoggedIn()) {
            setFlash('danger', 'Veuillez vous connecter pour accéder au portail.');
            redirect('/login');
        }
        $this->db = Database::getInstance()->getConnection();
        $this->rdvModel = new RendezVous($this->db);
    }

    /**
     * Load an appointment the logged-in patient or doctor takes part in, or redirect.
     */
    private function loadOwnRendezVous(int $rdvId): array {
        $rdv = $rdvId ? $this->rdvModel->getRendezVousById($rdvId) : false;

        if ($rdv) {
            $userId = getUserId();
            $role = getUserRole();
            if ($role === 'patient') {
                $stmt = $this->db->prepare("SELECT id FROM patients WHERE id_user = ?");
                $stmt->execute([$userId]);
                $ok = (int) $stmt->fetchColumn() === (int) $rdv['id_patient'];
            } elseif ($role === 'medecin') {
                $stmt = $this->db->prepare("SELECT id FROM medecins WHERE id_user = ?");
                $stmt->execute([$userId]);
                $ok = (int) $stmt->fetchColumn() === (int) $rdv['id_medecin'];
            } else {
                $ok = false;
            }
            if ($ok) {
                return $rdv;
            }
        }

        setFlash('danger', 'Rendez-vous introuvable.');
        redirect(getUserRole() === 'medecin' ? '/dashboard/medecin' : '/dashboard/patient');
    }

    /**
     * GET /rendezvous/{id}  and  GET /rendezvous/details?id=
     */
    public function details($params = []) {
        $id = (int) ($params['id'] ?? $_GET['id'] ?? 0);
        $rdv = $this->loadOwnRendezVous($id);

        $hasReviewed = false;
        if (getUserRole() === 'patient' && $rdv['statut'] === 'termine') {
            $hasReviewed = (new Review($this->db))->hasReviewed($rdv['id_patient'], $rdv['id_medecin']);
        }

        view('patient/rendezvous_details', ['rdv' => $rdv, 'hasReviewed' => $hasReviewed]);
    }

    /**
     * GET /teleconsultation?id=..&token=..
     */
    public function joinRoom() {
        $token = (string) ($_GET['token'] ?? '');
        $rdv = $this->loadOwnRendezVous((int) ($_GET['id'] ?? 0));

        if ($token === '' || empty($rdv['teleconsultation_token'])
            || !hash_equals((string) $rdv['teleconsultation_token'], $token)) {
            setFlash('danger', 'Lien de téléconsultation invalide.');
            redirect('/rendezvous/' . (int) $rdv['id']);
        }

        if (empty($rdv['teleconsultation_enabled'])) {
            setFlash('danger', "La téléconsultation n'est pas encore activée pour ce rendez-vous.");
            redirect('/rendezvous/' . (int) $rdv['id']);
        }

        if (!in_array($rdv['statut'], ['en_attente', 'confirme'], true)) {
            setFlash('danger', 'Ce rendez-vous est terminé ou annulé.');
            redirect('/rendezvous/' . (int) $rdv['id']);
        }

        // Stand-alone page (no main layout)
        require __DIR__ . '/../views/teleconsultation/room.php';
    }
}
