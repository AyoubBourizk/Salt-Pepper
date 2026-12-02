<?php
require_once __DIR__ . '/../config/database.php';

class Message {
    private $pdo;

    public function __construct($pdo = null) {
        $this->pdo = $pdo ?: getDBConnection();
    }

    public function send($senderUserId, $receiverUserId, $sujet, $corps) {
        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_user_id, receiver_user_id, sujet, corps, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$senderUserId, $receiverUserId, $sujet ?: null, $corps]);
        return $this->pdo->lastInsertId();
    }

    public function listForUser($userId, $limit = 50) {
        $stmt = $this->pdo->prepare("SELECT * FROM messages WHERE sender_user_id = ? OR receiver_user_id = ? ORDER BY created_at DESC, id DESC LIMIT ?");
        $stmt->execute([$userId, $userId, $limit]);
        return $stmt->fetchAll();
    }
}
?>
