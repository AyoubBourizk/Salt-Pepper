<?php
/**
 * API: Obtenir les créneaux disponibles
 */

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../controllers/PatientController.php';

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit();
}

$medecinId = (int) ($_GET['medecin_id'] ?? 0);
$date = (string) ($_GET['date'] ?? '');

if (!$medecinId || !isValidDate($date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Paramètres manquants']);
    exit();
}

$controller = new PatientController();
$creneaux = $controller->getCreneauxDisponibles($medecinId, $date);

echo json_encode($creneaux);

