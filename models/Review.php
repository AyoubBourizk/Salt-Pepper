<?php
/**
 * Modèle Review
 */

class Review {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function add($data) {
        $sql = "INSERT INTO reviews (id_patient, id_medecin, rating, comment) VALUES (:id_patient, :id_medecin, :rating, :comment)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id_patient' => $data['id_patient'],
            ':id_medecin' => $data['id_medecin'],
            ':rating' => $data['rating'],
            ':comment' => $data['comment']
        ]);
    }
    
    public function hasReviewed($id_patient, $id_medecin) {
        $sql = "SELECT COUNT(*) FROM reviews WHERE id_patient = :id_patient AND id_medecin = :id_medecin";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_patient' => $id_patient, ':id_medecin' => $id_medecin]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
