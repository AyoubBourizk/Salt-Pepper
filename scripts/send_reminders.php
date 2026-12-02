<?php
/**
 * Appointment reminders: e-mails every patient who has a confirmed appointment tomorrow.
 * Patients who turned off e-mail notifications in their settings are skipped.
 *
 * Run once a day (cron / Windows Task Scheduler):
 *   php scripts/send_reminders.php
 *   php scripts/send_reminders.php --date=2026-12-24   (reminders for another day)
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script must be run from the command line.\n");
}

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../includes/helpers.php';

$options = getopt('', ['date:']);
$day = $options['date'] ?? date('Y-m-d', strtotime('+1 day'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $day) || !strtotime($day)) {
    fwrite(STDERR, "Invalid --date, expected YYYY-MM-DD.\n");
    exit(2);
}

$pdo = getDBConnection();

$stmt = $pdo->prepare("
    SELECT r.id, r.date_rdv, r.heure_rdv, r.teleconsultation_enabled,
           u.email, u.prenom,
           mu.nom AS medecin_nom, m.adresse_cabinet
    FROM rendezvous r
    JOIN patients p ON r.id_patient = p.id
    JOIN users u ON p.id_user = u.id
    JOIN medecins m ON r.id_medecin = m.id
    JOIN users mu ON m.id_user = mu.id
    LEFT JOIN consents c ON c.user_id = u.id AND c.type = 'email_notifications'
    WHERE r.date_rdv = ? AND r.statut = 'confirme'
      AND u.statut = 'actif'
      AND (c.value IS NULL OR c.value = 1)
    ORDER BY r.heure_rdv
");
$stmt->execute([$day]);
$appointments = $stmt->fetchAll();

$sent = 0;
$failed = 0;
foreach ($appointments as $rdv) {
    $where = !empty($rdv['teleconsultation_enabled'])
        ? "Cette consultation a lieu en vidéo : connectez-vous au portail et ouvrez le rendez-vous pour rejoindre la salle."
        : 'Adresse du cabinet : ' . ($rdv['adresse_cabinet'] ?: 'voir le portail');

    $message = "Bonjour {$rdv['prenom']},\n\n"
        . "Rappel : vous avez rendez-vous avec le Dr {$rdv['medecin_nom']} le "
        . date('d/m/Y', strtotime($rdv['date_rdv'])) . ' à ' . date('H:i', strtotime($rdv['heure_rdv'])) . ".\n"
        . $where . "\n\n"
        . "Pour annuler ou modifier : " . rtrim(mailSetting('APP_URL', ''), '/') . "/dashboard/patient\n\n"
        . "Cordialement,\nL'équipe Salt & Pepper Care";

    if (sendMail($rdv['email'], 'Rappel : votre rendez-vous du ' . date('d/m/Y', strtotime($rdv['date_rdv'])), $message)) {
        $sent++;
    } else {
        $failed++;
    }
}

echo "Reminders for $day: $sent sent, $failed failed.\n";
exit($failed > 0 ? 1 : 0);
