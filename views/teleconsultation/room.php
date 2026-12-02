<?php
/**
 * Video consultation room (Jitsi Meet embed). Expects $rdv from RendezVousController::joinRoom().
 * The room name is derived from the appointment's secret token, so it cannot be guessed.
 */
$jitsiDomain = $_ENV['JITSI_DOMAIN'] ?? getenv('JITSI_DOMAIN') ?: 'meet.jit.si';
$jitsiDomain = preg_replace('/[^a-z0-9.\-:]/i', '', $jitsiDomain);
$roomName = 'SaltPepperCare-' . substr(hash('sha256', 'room|' . $rdv['teleconsultation_token']), 0, 40);
$isDoctor = getUserRole() === 'medecin';
$displayName = $isDoctor
    ? 'Dr ' . $rdv['medecin_prenom'] . ' ' . $rdv['medecin_nom']
    : $rdv['patient_prenom'] . ' ' . $rdv['patient_nom'];
$otherName = $isDoctor
    ? $rdv['patient_prenom'] . ' ' . $rdv['patient_nom']
    : 'Dr ' . $rdv['medecin_prenom'] . ' ' . $rdv['medecin_nom'];
$backUrl = url('/rendezvous/' . (int) $rdv['id']);
$json = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Téléconsultation - Salt &amp; Pepper Care</title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/main.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html, body { margin: 0; height: 100%; background: #111; color: #fff; }
        .room-header { height: 56px; display: flex; align-items: center; justify-content: space-between; padding: 0 1.25rem; background: #1a1a1a; border-bottom: 1px solid #333; }
        .room-header .who { font-weight: 600; }
        .room-header .when { color: #9ca3af; font-size: 0.875rem; margin-left: 0.75rem; }
        .room-header a { color: #fff; text-decoration: none; background: #ef4444; padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.875rem; }
        #meet { height: calc(100vh - 56px); }
        .fallback { padding: 3rem; text-align: center; color: #9ca3af; }
        .fallback a { color: #60a5fa; }
    </style>
</head>
<body>
    <div class="room-header">
        <div>
            <span class="who"><i class="fas fa-video"></i> Consultation avec <?= e($otherName) ?></span>
            <span class="when"><?= e(date('d/m/Y', strtotime($rdv['date_rdv'])) . ' à ' . date('H:i', strtotime($rdv['heure_rdv']))) ?></span>
        </div>
        <a href="<?= e($backUrl) ?>"><i class="fas fa-phone-slash"></i> Quitter</a>
    </div>
    <div id="meet">
        <div class="fallback" id="fallback">Chargement de la salle vidéo…</div>
    </div>

    <script src="https://<?= e($jitsiDomain) ?>/external_api.js"></script>
    <script>
        (function () {
            var backUrl = <?= json_encode($backUrl, $json) ?>;
            var directUrl = <?= json_encode('https://' . $jitsiDomain . '/' . $roomName, $json) ?>;
            var fallback = document.getElementById('fallback');

            if (typeof JitsiMeetExternalAPI === 'undefined') {
                fallback.innerHTML = '';
                fallback.append('Impossible de charger la vidéo intégrée. ');
                var link = document.createElement('a');
                link.href = directUrl;
                link.target = '_blank';
                link.rel = 'noopener';
                link.textContent = 'Ouvrir la salle dans un nouvel onglet';
                fallback.appendChild(link);
                return;
            }

            fallback.remove();
            var api = new JitsiMeetExternalAPI(<?= json_encode($jitsiDomain, $json) ?>, {
                roomName: <?= json_encode($roomName, $json) ?>,
                parentNode: document.getElementById('meet'),
                width: '100%',
                height: '100%',
                lang: 'fr',
                userInfo: { displayName: <?= json_encode($displayName, $json) ?> },
                configOverwrite: { prejoinPageEnabled: true, disableDeepLinking: true },
                interfaceConfigOverwrite: { SHOW_JITSI_WATERMARK: false }
            });
            api.addListener('readyToClose', function () { window.location.href = backUrl; });
        })();
    </script>
</body>
</html>
