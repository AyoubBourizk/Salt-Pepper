<?php
/**
 * API Stats Médecin
 */

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

if (!isLoggedIn() || $_SESSION['role'] !== 'medecin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$userId = getUserId();
$pdo = getDBConnection();

// Get doctor ID
$stmt = $pdo->prepare("SELECT id FROM medecins WHERE id_user = ?");
$stmt->execute([$userId]);
$medecin = $stmt->fetch();

if (!$medecin) {
    echo json_encode(['error' => 'Doctor not found']);
    exit();
}

// Stats: Appointments per month (last 6 months)
$sql = "
    SELECT 
        DATE_FORMAT(date_rdv, '%Y-%m') as month, 
        COUNT(*) as count 
    FROM rendezvous 
    WHERE id_medecin = ? 
    AND date_rdv >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month 
    ORDER BY month ASC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$medecin['id']]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats: Appointments by status
$sql = "
    SELECT statut, COUNT(*) as count 
    FROM rendezvous 
    WHERE id_medecin = ? 
    GROUP BY statut
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$medecin['id']]);
$status = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'appointments_per_month' => $appointments,
    'status_distribution' => $status
]);

