<?php
/**
 * Simple Rule-Based Chatbot API
 */

header('Content-Type: application/json');

$input = mb_substr(trim((string) ($_POST['message'] ?? '')), 0, 500);
$response = "Je suis désolé, je n'ai pas compris votre question. Pouvez-vous la reformuler ?";

// Simple rule-based responses
if (stripos($input, 'bonjour') !== false || stripos($input, 'salut') !== false) {
    $response = "Bonjour ! Comment puis-je vous aider aujourd'hui ?";
} elseif (stripos($input, 'rendez-vous') !== false || stripos($input, 'rdv') !== false) {
    $response = "Pour prendre rendez-vous, utilisez notre système de recherche pour trouver un médecin, puis cliquez sur 'Prendre RDV'.";
} elseif (stripos($input, 'médecin') !== false || stripos($input, 'docteur') !== false) {
    $response = "Vous pouvez rechercher un médecin par spécialité ou par ville en utilisant notre barre de recherche en haut de la page.";
} elseif (stripos($input, 'annuler') !== false) {
    $response = "Pour annuler un rendez-vous, allez dans 'Mes Rendez-vous' et cliquez sur le rendez-vous concerné pour voir les options d'annulation.";
} elseif (stripos($input, 'horaires') !== false || stripos($input, 'disponibilités') !== false) {
    $response = "Les horaires disponibles sont affichés lors de la prise de rendez-vous. Sélectionnez d'abord un médecin pour voir ses disponibilités.";
} elseif (stripos($input, 'urgence') !== false) {
    $response = "En cas d'urgence médicale, composez le 141 (SAMU) ou rendez-vous aux urgences les plus proches. Cette plateforme est pour les consultations planifiées.";
} elseif (stripos($input, 'téléconsultation') !== false || stripos($input, 'video') !== false) {
    $response = "Certains médecins proposent des téléconsultations. Lors de la prise de rendez-vous, vous verrez si cette option est disponible.";
} elseif (stripos($input, 'prix') !== false || stripos($input, 'coût') !== false || stripos($input, 'tarif') !== false) {
    $response = "Les tarifs varient selon le médecin et votre couverture d'assurance. Contactez directement le cabinet pour plus d'informations sur les prix.";
}

echo json_encode(['response' => $response]);

