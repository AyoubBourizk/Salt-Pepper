<?php
/**
 * Modèle Médecin
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/User.php';

class Medecin extends User {
    public function __construct($pdo = null) {
        parent::__construct($pdo);
    }

    /**
     * Créer un médecin
     */
    public function createMedecin($userId, $data) {
        $sql = "INSERT INTO medecins (id_user, specialite, adresse_cabinet, telephone, numero_ordre, description, tarif_consultation)
                VALUES (:id_user, :specialite, :adresse_cabinet, :telephone, :numero_ordre, :description, :tarif_consultation)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_user' => $userId,
            'specialite' => $data['specialite'],
            'adresse_cabinet' => $data['adresse_cabinet'],
            'telephone' => $data['telephone'],
            'numero_ordre' => $data['numero_ordre'] ?? null,
            'description' => $data['description'] ?? null,
            'tarif_consultation' => $data['tarif_consultation'] ?? null
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Récupérer un médecin par ID utilisateur
     */
    public function getByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT m.*, u.nom, u.prenom, u.email, u.statut, u.avatar_url
            FROM medecins m
            JOIN users u ON m.id_user = u.id
            WHERE m.id_user = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    /**
     * Récupérer un médecin par ID médecin
     */
    public function getById($medecinId) {
        $stmt = $this->pdo->prepare("
            SELECT m.*, u.nom, u.prenom, u.email, u.avatar_url
            FROM medecins m
            JOIN users u ON m.id_user = u.id
            WHERE m.id = ?
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetch();
    }

    /**
     * Alias pour compatibilité
     */
    public function getMedecinByUserId($userId) {
        return $this->getByUserId($userId);
    }

    /**
     * Récupérer tous les médecins
     */
    public function getAll($limit = 50, $offset = 0) {
        $stmt = $this->pdo->prepare("
            SELECT m.*, u.nom, u.prenom, u.email
            FROM medecins m
            JOIN users u ON m.id_user = u.id
            WHERE u.statut = 'actif'
            ORDER BY u.nom, u.prenom
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    /**
     * Rechercher des médecins par spécialité
     */
    public function searchBySpecialty($specialty, $limit = 20) {
        $stmt = $this->pdo->prepare("
            SELECT m.*, u.nom, u.prenom, u.email
            FROM medecins m
            JOIN users u ON m.id_user = u.id
            WHERE m.specialite LIKE ? AND u.statut = 'actif'
            ORDER BY u.nom, u.prenom
            LIMIT ?
        ");
        $stmt->execute(['%' . $specialty . '%', $limit]);
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les disponibilités d'un médecin
     */
    public function getAvailability($medecinId) {
        $stmt = $this->pdo->prepare("SELECT * FROM disponibilites WHERE id_medecin = ? ORDER BY jour_semaine, heure_debut");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll();
    }

    /**
     * Ajouter une disponibilité
     */
    public function addAvailability($medecinId, $data) {
        $sql = "INSERT INTO disponibilites (id_medecin, jour_semaine, heure_debut, heure_fin, date_specifique)
                VALUES (:id_medecin, :jour_semaine, :heure_debut, :heure_fin, :date_specifique)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id_medecin' => $medecinId,
            'jour_semaine' => $data['jour_semaine'],
            'heure_debut' => $data['heure_debut'],
            'heure_fin' => $data['heure_fin'],
            'date_specifique' => $data['date_specifique'] ?? null
        ]);
    }

    /**
     * Supprimer une disponibilité
     */
    public function deleteAvailability($availabilityId, $medecinId) {
        $stmt = $this->pdo->prepare("DELETE FROM disponibilites WHERE id = ? AND id_medecin = ?");
        return $stmt->execute([$availabilityId, $medecinId]);
    }

    /**
     * Récupérer les rendez-vous d'un médecin
     */
    public function getAppointments($medecinId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, p.nom as patient_nom, p.prenom as patient_prenom,
                   u.email as patient_email
            FROM rendezvous r
            JOIN patients pat ON r.id_patient = pat.id
            JOIN users u ON pat.id_user = u.id
            JOIN users p ON pat.id_user = p.id
            WHERE r.id_medecin = ?
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll();
    }

    /**
     * Confirmer un rendez-vous
     */
    public function confirmAppointment($appointmentId, $medecinId) {
        $stmt = $this->pdo->prepare("
            UPDATE rendezvous
            SET statut = 'confirme'
            WHERE id = ? AND id_medecin = ? AND statut = 'en_attente'
        ");
        return $stmt->execute([$appointmentId, $medecinId]);
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancelAppointment($appointmentId, $medecinId) {
        $stmt = $this->pdo->prepare("
            UPDATE rendezvous
            SET statut = 'annule'
            WHERE id = ? AND id_medecin = ?
        ");
        return $stmt->execute([$appointmentId, $medecinId]);
    }

    /**
     * Mettre à jour les informations du médecin
     */
    public function updateMedecin($userId, $data) {
        $sql = "UPDATE medecins SET ";
        $params = [];
        $updates = [];

        foreach ($data as $field => $value) {
            if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) {
                throw new InvalidArgumentException("Invalid column name: $field");
            }
            $updates[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql .= implode(', ', $updates) . " WHERE id_user = :id_user";
        $params['id_user'] = $userId;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Récupérer les spécialités disponibles
     */
    public function getSpecialites() {
        $stmt = $this->pdo->query("SELECT DISTINCT specialite FROM medecins WHERE specialite IS NOT NULL AND specialite != ''");
        $dbSpecialties = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $allSpecialties = [
            'Allergologie', 'Anesthésie-réanimation', 'Biologie médicale', 'Cardiologie', 
            'Chirurgie générale', 'Chirurgie dentaire', 'Dermatologie', 'Endocrinologie', 
            'Gastro-entérologie', 'Gériatrie', 'Gynécologie', 'Hématologie', 
            'Médecine générale', 'Médecine interne', 'Médecine du travail', 
            'Néphrologie', 'Neurologie', 'Nutrition', 'Oncologie', 
            'Ophtalmologie', 'Orthopédie', 'Otorhinolaryngologie (ORL)', 
            'Pédiatrie', 'Pneumologie', 'Psychiatrie', 'Radiologie', 
            'Rhumatologie', 'Urologie'
        ];

        // Merge and unique
        $specialties = array_unique(array_merge($dbSpecialties, $allSpecialties));
        sort($specialties);
        
        return $specialties;
    }

    public function searchBySpecialtyAndCity($specialty = null, $city = null, $limit = 50, $teleOnly = false) {
        $sql = "SELECT m.*, u.nom, u.prenom, u.email FROM medecins m JOIN users u ON m.id_user = u.id WHERE u.statut = 'actif'";
        $params = [];
        if ($specialty) { $sql .= " AND m.specialite LIKE ?"; $params[] = '%' . $specialty . '%'; }
        if ($city) { $sql .= " AND m.adresse_cabinet LIKE ?"; $params[] = '%' . $city . '%'; }
        if ($teleOnly) { $sql .= " AND m.tele_offer = 1"; }
        $sql .= " ORDER BY u.nom, u.prenom LIMIT ?";
        $params[] = $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    /**
     * Récupérer les patients du médecin (ceux qui ont pris RDV)
     */
    public function getPatients($medecinId) {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT p.*, u.nom, u.prenom, u.email, u.id as user_id,
                   (SELECT MAX(date_rdv) FROM rendezvous WHERE id_patient = p.id AND id_medecin = ?) as dernier_rdv
            FROM patients p
            JOIN users u ON p.id_user = u.id
            JOIN rendezvous r ON p.id = r.id_patient
            WHERE r.id_medecin = ?
            ORDER BY u.nom, u.prenom
        ");
        $stmt->execute([$medecinId, $medecinId]);
        return $stmt->fetchAll();
    }

    /**
     * True when the patient has (or had) at least one appointment with this doctor.
     * Used to restrict access to medical data to the patient's own doctors.
     */
    public function hasPatient($medecinId, $patientId): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM rendezvous WHERE id_medecin = ? AND id_patient = ? LIMIT 1");
        $stmt->execute([(int) $medecinId, (int) $patientId]);
        return (bool) $stmt->fetchColumn();
    }
}
