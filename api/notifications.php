<?php
/**
 * API Notifications
 */

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['count' => 0, 'notifications' => []]);
    exit();
}

$userId = getUserId();
$pdo = getDBConnection();

// Fetch unread messages count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM messages WHERE receiver_user_id = ? AND read_at IS NULL");
$stmt->execute([$userId]);
$msgCount = (int)($stmt->fetch()['count'] ?? 0);

// Fetch upcoming appointments (e.g., today)
$role = $_SESSION['role'];
$notifications = [];

if ($msgCount > 0) {
    $notifications[] = [
        'type' => 'message',
        'text' => "Vous avez $msgCount nouveau(x) message(s).",
        'link' => url($role === 'medecin' ? '/dashboard/medecin/messages' : '/dashboard/patient/messages')
    ];
}

// Check for appointments today
if ($role === 'patient') {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM rendezvous r JOIN patients p ON r.id_patient = p.id WHERE p.id_user = ? AND r.date_rdv = CURDATE() AND r.statut = 'confirme'");
    $stmt->execute([$userId]);
    $rdvCount = $stmt->fetch()['count'];
    if ($rdvCount > 0) {
        $notifications[] = [
            'type' => 'rdv',
            'text' => "Vous avez $rdvCount rendez-vous aujourd'hui.",
            'link' => url('/dashboard/patient')
        ];
    }
}

echo json_encode([
    'count' => count($notifications),
    'notifications' => $notifications
]);

