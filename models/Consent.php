<?php
require_once __DIR__ . '/../config/database.php';

class Consent {
    private $pdo;
    public function __construct($pdo = null) { $this->pdo = $pdo ?: getDBConnection(); }
    public function set($userId, $type, $value) {
        $stmt = $this->pdo->prepare("SELECT id FROM consents WHERE user_id = ? AND type = ?");
        $stmt->execute([$userId, $type]);
        $row = $stmt->fetch();
        if ($row) {
            $st = $this->pdo->prepare("UPDATE consents SET value = ?, updated_at = NOW() WHERE id = ?");
            return $st->execute([$value ? 1 : 0, $row['id']]);
        } else {
            $st = $this->pdo->prepare("INSERT INTO consents (user_id, type, value, updated_at) VALUES (?, ?, ?, NOW())");
            return $st->execute([$userId, $type, $value ? 1 : 0]);
        }
    }
    public function getAll($userId) {
        $stmt = $this->pdo->prepare("SELECT type, value FROM consents WHERE user_id = ?");
        $stmt->execute([$userId]);
        $out = [];
        foreach ($stmt->fetchAll() as $r) { $out[$r['type']] = (int)$r['value']; }
        return $out;
    }
    public function has($userId, $type) {
        $stmt = $this->pdo->prepare("SELECT value FROM consents WHERE user_id = ? AND type = ?");
        $stmt->execute([$userId, $type]);
        $row = $stmt->fetch();
        return $row ? ((int)$row['value'] === 1) : false;
    }
}
?>
