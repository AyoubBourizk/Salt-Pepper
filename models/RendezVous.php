<?php
/**
 * Modèle RendezVous - Gestion des rendez-vous
 * Portail Médical - Gestion des Rendez-vous
 */

class RendezVous {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Créer un nouveau rendez-vous
     */
    public function create($data) {
        $sql = "INSERT INTO rendezvous (id_patient, id_medecin, date_rdv, heure_rdv, statut, motif, notes) 
                VALUES (:id_patient, :id_medecin, :date_rdv, :heure_rdv, :statut, :motif, :notes)";
        
        $stmt = $this->conn->prepare($sql);
        
        try {
            $stmt->execute([
                ':id_patient' => $data['id_patient'],
                ':id_medecin' => $data['id_medecin'],
                ':date_rdv' => $data['date_rdv'],
                ':heure_rdv' => $data['heure_rdv'],
                ':statut' => $data['statut'] ?? 'en_attente',
                ':motif' => $data['motif'] ?? null,
                ':notes' => $data['notes'] ?? null
            ]);
            return $this->conn->lastInsertId();
        } catch (PDOException $e) {
            error_log("RendezVous::create SQL Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtenir un rendez-vous par son ID
     */
    public function getRendezVousById($id) {
        $sql = "SELECT r.*, 
                p.id as patient_id, u_p.nom as patient_nom, u_p.prenom as patient_prenom, u_p.email as patient_email,
                m.id as medecin_id, u_m.nom as medecin_nom, u_m.prenom as medecin_prenom, m.specialite
                FROM rendezvous r
                INNER JOIN patients p ON r.id_patient = p.id
                INNER JOIN users u_p ON p.id_user = u_p.id
                INNER JOIN medecins m ON r.id_medecin = m.id
                INNER JOIN users u_m ON m.id_user = u_m.id
                WHERE r.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les rendez-vous d'un patient
     */
    public function getRendezVousByPatient($id_patient, $statut = null) {
        $sql = "SELECT r.*, 
                m.specialite, u_m.nom as medecin_nom, u_m.prenom as medecin_prenom,
                m.adresse_cabinet, m.telephone as medecin_telephone
                FROM rendezvous r
                INNER JOIN medecins m ON r.id_medecin = m.id
                INNER JOIN users u_m ON m.id_user = u_m.id
                WHERE r.id_patient = :id_patient";
        
        $params = [':id_patient' => $id_patient];
        
        if ($statut) {
            $sql .= " AND r.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        $sql .= " ORDER BY r.date_rdv DESC, r.heure_rdv DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les rendez-vous d'un médecin
     */
    public function getRendezVousByMedecin($id_medecin, $statut = null, $date = null) {
        $sql = "SELECT r.*, 
                u_p.nom as patient_nom, u_p.prenom as patient_prenom, u_p.email as patient_email,
                p.telephone as patient_telephone
                FROM rendezvous r
                INNER JOIN patients p ON r.id_patient = p.id
                INNER JOIN users u_p ON p.id_user = u_p.id
                WHERE r.id_medecin = :id_medecin";
        
        $params = [':id_medecin' => $id_medecin];
        
        if ($statut) {
            $sql .= " AND r.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        if ($date) {
            $sql .= " AND r.date_rdv = :date";
            $params[':date'] = $date;
        }
        
        $sql .= " ORDER BY r.date_rdv ASC, r.heure_rdv ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Mettre à jour le statut d'un rendez-vous
     */
    public function updateStatut($id, $statut, $notes = null) {
        $sql = "UPDATE rendezvous SET statut = :statut";
        $params = [':statut' => $statut, ':id' => $id];
        
        if ($notes !== null) {
            $sql .= ", notes = :notes";
            $params[':notes'] = $notes;
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Mettre à jour un rendez-vous
     */
    public function update($id, $data) {
        $allowedFields = ['date_rdv', 'heure_rdv', 'statut', 'motif', 'notes'];
        $updates = [];
        $params = [':id' => $id];
        
        foreach ($data as $field => $value) {
            if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) {
                throw new InvalidArgumentException("Invalid column name: $field");
            }
            if (in_array($field, $allowedFields)) {
                $updates[] = "$field = :$field";
                $params[":$field"] = $value;
            }
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $sql = "UPDATE rendezvous SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute($params);
    }

    public function enableTeleconsultation($id, $url, $token) {
        $sql = "UPDATE rendezvous SET teleconsultation_url = :url, teleconsultation_token = :token, teleconsultation_enabled = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':url' => $url, ':token' => $token, ':id' => $id]);
    }
    
    /**
     * Supprimer un rendez-vous
     */
    public function delete($id) {
        $sql = "DELETE FROM rendezvous WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Vérifier si un créneau est disponible pour un médecin
     * Vérifie à la fois les disponibilités et les rendez-vous déjà pris
     */
    public function isCreneauDisponible($id_medecin, $date_rdv, $heure_rdv, $checkDisponibilite = true) {
        // Vérifier d'abord si le créneau n'est pas déjà pris
        $sql = "SELECT COUNT(*) as total FROM rendezvous 
                WHERE id_medecin = :id_medecin 
                AND date_rdv = :date_rdv 
                AND heure_rdv = :heure_rdv 
                AND statut NOT IN ('annule', 'termine')";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id_medecin' => $id_medecin,
            ':date_rdv' => $date_rdv,
            ':heure_rdv' => $heure_rdv
        ]);
        
        $result = $stmt->fetch();
        if ($result['total'] > 0) {
            return false;
        }
        
        // Si on doit vérifier les disponibilités
        if ($checkDisponibilite) {
            // Charger le modèle Disponibilite si disponible
            if (class_exists('Disponibilite')) {
                $disponibiliteModel = new Disponibilite($this->conn);
                return $disponibiliteModel->isCreneauDansDisponibilite($id_medecin, $date_rdv, $heure_rdv);
            }
        }
        
        return true;
    }
    
    /**
     * Obtenir les statistiques des rendez-vous
     */
    public function getStatistics($date_debut = null, $date_fin = null) {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                SUM(CASE WHEN statut = 'confirme' THEN 1 ELSE 0 END) as confirmes,
                SUM(CASE WHEN statut = 'annule' THEN 1 ELSE 0 END) as annules,
                SUM(CASE WHEN statut = 'termine' THEN 1 ELSE 0 END) as termines
                FROM rendezvous";
        
        $params = [];
        
        if ($date_debut && $date_fin) {
            $sql .= " WHERE date_rdv BETWEEN :date_debut AND :date_fin";
            $params[':date_debut'] = $date_debut;
            $params[':date_fin'] = $date_fin;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir tous les rendez-vous (pour l'admin)
     */
    public function getAllRendezVous($statut = null, $limit = null, $offset = 0) {
        $sql = "SELECT r.*, 
                u_p.nom as patient_nom, u_p.prenom as patient_prenom,
                u_m.nom as medecin_nom, u_m.prenom as medecin_prenom, m.specialite
                FROM rendezvous r
                INNER JOIN patients p ON r.id_patient = p.id
                INNER JOIN users u_p ON p.id_user = u_p.id
                INNER JOIN medecins m ON r.id_medecin = m.id
                INNER JOIN users u_m ON m.id_user = u_m.id";
        
        $params = [];
        
        if ($statut) {
            $sql .= " WHERE r.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        $sql .= " ORDER BY r.date_rdv DESC, r.heure_rdv DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les rendez-vous à venir d'un patient
     */
    public function getRendezVousAVenirByPatient($id_patient) {
        $sql = "SELECT r.*, 
                m.specialite, u_m.nom as medecin_nom, u_m.prenom as medecin_prenom,
                m.adresse_cabinet, m.telephone as medecin_telephone
                FROM rendezvous r
                INNER JOIN medecins m ON r.id_medecin = m.id
                INNER JOIN users u_m ON m.id_user = u_m.id
                WHERE r.id_patient = :id_patient 
                AND (r.date_rdv > CURDATE() OR (r.date_rdv = CURDATE() AND r.heure_rdv > CURTIME()))
                AND r.statut NOT IN ('annule', 'termine')
                ORDER BY r.date_rdv ASC, r.heure_rdv ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_patient' => $id_patient]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les rendez-vous passés d'un patient
     */
    public function getRendezVousPassesByPatient($id_patient) {
        $sql = "SELECT r.*, 
                m.specialite, u_m.nom as medecin_nom, u_m.prenom as medecin_prenom,
                m.adresse_cabinet, m.telephone as medecin_telephone
                FROM rendezvous r
                INNER JOIN medecins m ON r.id_medecin = m.id
                INNER JOIN users u_m ON m.id_user = u_m.id
                WHERE r.id_patient = :id_patient 
                AND (r.date_rdv < CURDATE() OR (r.date_rdv = CURDATE() AND r.heure_rdv < CURTIME()))
                ORDER BY r.date_rdv DESC, r.heure_rdv DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_patient' => $id_patient]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les rendez-vous du jour pour un médecin
     */
    public function getRendezVousDuJour($id_medecin) {
        return $this->getRendezVousByMedecin($id_medecin, null, date('Y-m-d'));
    }

    /**
     * Obtenir le prochain rendez-vous à venir pour un médecin
     */
    public function getNextRendezVousByMedecin($id_medecin) {
        $sql = "SELECT r.*, 
                u_p.nom as patient_nom, u_p.prenom as patient_prenom
                FROM rendezvous r
                INNER JOIN patients p ON r.id_patient = p.id
                INNER JOIN users u_p ON p.id_user = u_p.id
                WHERE r.id_medecin = :id_medecin 
                AND (r.date_rdv > CURDATE() OR (r.date_rdv = CURDATE() AND r.heure_rdv > CURTIME()))
                AND r.statut NOT IN ('annule', 'termine')
                ORDER BY r.date_rdv ASC, r.heure_rdv ASC
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_medecin' => $id_medecin]);
        
        return $stmt->fetch();
    }
}

