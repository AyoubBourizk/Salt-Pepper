<?php
/**
 * Modèle Vaccination
 */

class Vaccination {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getByPatient($patientId) {
        $stmt = $this->conn->prepare("SELECT * FROM vaccinations WHERE id_patient = ? ORDER BY date_administered DESC");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function add($data) {
        $sql = "INSERT INTO vaccinations (id_patient, vaccine_name, date_administered, next_dose_date, notes) 
                VALUES (:id_patient, :vaccine_name, :date_administered, :next_dose_date, :notes)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }
}
