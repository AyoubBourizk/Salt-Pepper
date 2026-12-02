<?php
/**
 * Modèle Waitlist
 */

class Waitlist {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function add($data) {
        $sql = "INSERT INTO waitlists (id_patient, id_medecin, preferred_date, preferred_time_start, preferred_time_end) 
                VALUES (:id_patient, :id_medecin, :preferred_date, :preferred_time_start, :preferred_time_end)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function getByPatient($id_patient) {
        $sql = "SELECT w.*, u.nom, u.prenom, m.specialite 
                FROM waitlists w 
                JOIN medecins m ON w.id_medecin = m.id 
                JOIN users u ON m.id_user = u.id
                WHERE w.id_patient = ? AND w.notified = 0 
                ORDER BY w.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll();
    }
    
    public function getByMedecin($id_medecin) {
        $sql = "SELECT w.*, p.id as patient_id, u.nom, u.prenom, u.email, p.telephone
                FROM waitlists w 
                JOIN patients p ON w.id_patient = p.id
                JOIN users u ON p.id_user = u.id
                WHERE w.id_medecin = ? AND w.notified = 0 
                ORDER BY w.created_at ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll();
    }
    
    public function removeForPatient($id, $id_patient) {
        $sql = "DELETE FROM waitlists WHERE id = ? AND id_patient = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id, $id_patient]);
    }
    
    public function markNotified($id) {
        $sql = "UPDATE waitlists SET notified = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    /**
     * Trouver des correspondances dans la liste d'attente pour un créneau libéré
     */
    public function findMatches($id_medecin, $date, $time) {
        // Logique simplifiée : trouver ceux qui veulent ce jour là (ou cette plage)
        // Dans une vraie app, on vérifierait si preferred_date == date ET time dans preferred bucket
        
        $sql = "SELECT w.*, p.id_user 
                FROM waitlists w 
                JOIN patients p ON w.id_patient = p.id
                WHERE w.id_medecin = ? 
                AND w.preferred_date = ? 
                AND w.notified = 0";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id_medecin, $date]);
        return $stmt->fetchAll();
    }
}
?>
