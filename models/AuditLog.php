<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Security audit trail. Never pass secrets (passwords, 2FA or reset codes) in $payload.
 */
class AuditLog {
    private $pdo;

    public function __construct($pdo = null) {
        $this->pdo = $pdo ?: getDBConnection();
    }

    public function log($userId, $eventType, $entity, $entityId, $payload = []) {
        $stmt = $this->pdo->prepare("INSERT INTO audit_logs (user_id, event_type, entity, entity_id, payload, ip, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt->execute([$userId, $eventType, $entity, $entityId, json_encode($payload), $ip]);
        return $this->pdo->lastInsertId();
    }
}
