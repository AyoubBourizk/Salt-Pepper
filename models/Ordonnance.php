<?php
require_once __DIR__ . '/../config/database.php';

class Ordonnance {
    private $pdo;

    public function __construct($pdo = null) {
        $this->pdo = $pdo ?: getDBConnection();
    }

    public function createByMedecinUser($medecinUserId, $patientUserId, $texte) {
        $medecinId = $this->getMedecinIdByUser($medecinUserId);
        $patientId = $this->getPatientIdByUser($patientUserId);
        if (!$medecinId || !$patientId) {
            throw new Exception('Médecin ou patient introuvable');
        }
        $stmt = $this->pdo->prepare("INSERT INTO ordonnances (patient_id, medecin_id, texte, date_prescription, statut) VALUES (?, ?, ?, CURDATE(), 'actif')");
        $stmt->execute([$patientId, $medecinId, $texte]);
        return $this->pdo->lastInsertId();
    }

    public function listForPatientUser($patientUserId, $limit = 50) {
        $patientId = $this->getPatientIdByUser($patientUserId);
        if (!$patientId) { return []; }
        $stmt = $this->pdo->prepare("SELECT o.* FROM ordonnances o WHERE o.patient_id = ? ORDER BY o.date_prescription DESC, o.id DESC LIMIT ?");
        $stmt->execute([$patientId, $limit]);
        return $stmt->fetchAll();
    }

    public function listByMedecinUser($medecinUserId, $limit = 50) {
        $medecinId = $this->getMedecinIdByUser($medecinUserId);
        if (!$medecinId) { return []; }
        $stmt = $this->pdo->prepare("SELECT o.* FROM ordonnances o WHERE o.medecin_id = ? ORDER BY o.date_prescription DESC, o.id DESC LIMIT ?");
        $stmt->execute([$medecinId, $limit]);
        return $stmt->fetchAll();
    }

    private function getMedecinIdByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT id FROM medecins WHERE id_user = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ? (int)$row['id'] : null;
    }

    private function getPatientIdByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT id FROM patients WHERE id_user = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ? (int)$row['id'] : null;
    }
}
?>
