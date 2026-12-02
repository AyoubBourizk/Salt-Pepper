<?php
/**
 * Fill a DEVELOPMENT database with fictional demo data.
 *
 *   php database/seed.php            (asks before wiping data)
 *   php database/seed.php --force    (no question, e.g. in CI)
 *
 * All demo accounts share one password, taken from the SEED_PASSWORD
 * environment variable or generated randomly and printed at the end.
 * All e-mail addresses use the reserved example.com domain.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script must be run from the command line.\n");
}

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../includes/helpers.php';

if (appEnv() === 'production') {
    fwrite(STDERR, "Refusing to seed: APP_ENV is 'production'.\n");
    exit(1);
}

if (!in_array('--force', $argv, true)) {
    echo "This will DELETE all users, appointments and records in database '" . DB_NAME . "'. Continue? [y/N] ";
    if (strtolower(trim((string) fgets(STDIN))) !== 'y') {
        exit("Aborted.\n");
    }
}

$password = getenv('SEED_PASSWORD') ?: ('Demo-' . bin2hex(random_bytes(4)) . 'A1');
$hash = password_hash($password, PASSWORD_DEFAULT);
$db = Database::getInstance()->getConnection();

try {
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    foreach (['answers', 'questions', 'reviews', 'waitlists', 'vaccinations', 'messages', 'ordonnances',
              'dossiers', 'disponibilites', 'rendezvous', 'medical_info', 'consents',
              'password_resets', 'audit_logs', 'factures', 'analyses', 'patients', 'medecins', 'users'] as $table) {
        $db->exec("TRUNCATE TABLE `$table`");
    }
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");

    $insertUser = $db->prepare("INSERT INTO users (email, mot_de_passe, role, admin_type, prenom, nom, statut) VALUES (?, ?, ?, ?, ?, ?, 'actif')");
    $user = function (string $email, string $role, string $prenom, string $nom, ?string $adminType = null) use ($insertUser, $hash, $db): int {
        $insertUser->execute([$email, $hash, $role, $adminType, $prenom, $nom]);
        return (int) $db->lastInsertId();
    };

    // Admin
    $user('admin@example.com', 'admin', 'Admin', 'Demo', 'primary');

    // Doctors (fictional)
    $doctors = [
        ['medecin@example.com', 'Camille', 'Durand', 'Médecine générale', 'Casablanca'],
        ['cardio@example.com', 'Yanis', 'Morel', 'Cardiologie', 'Casablanca'],
        ['pediatre@example.com', 'Lina', 'Garnier', 'Pédiatrie', 'Rabat'],
        ['dermato@example.com', 'Hugo', 'Lemoine', 'Dermatologie', 'Marrakech'],
    ];
    $insertDoc = $db->prepare("
        INSERT INTO medecins (id_user, specialite, adresse_cabinet, telephone, city, bio, tarif_consultation, accepted_insurances)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $doctorIds = [];
    foreach ($doctors as [$email, $prenom, $nom, $spec, $city]) {
        $uid = $user($email, 'medecin', $prenom, $nom);
        $insertDoc->execute([$uid, $spec, "1 rue de la Démo, $city", '0600000000', $city,
            "Profil de démonstration ($spec).", 300, json_encode(['CNSS', 'CNOPS'])]);
        $doctorIds[] = (int) $db->lastInsertId();
    }

    // Patients (fictional)
    $patients = [
        ['patient@example.com', 'Alex', 'Martin', '1990-01-01', 'M'],
        ['patiente@example.com', 'Sam', 'Bernard', '1992-07-10', 'F'],
        ['patient3@example.com', 'Noa', 'Petit', '1978-11-25', 'Autre'],
    ];
    $insertPat = $db->prepare("INSERT INTO patients (id_user, date_naissance, sexe, telephone, adresse) VALUES (?, ?, ?, ?, ?)");
    $insertMed = $db->prepare("INSERT INTO medical_info (user_id, groupe_sanguin, allergies) VALUES (?, ?, ?)");
    $patientIds = [];
    foreach ($patients as [$email, $prenom, $nom, $birth, $sexe]) {
        $uid = $user($email, 'patient', $prenom, $nom);
        $insertPat->execute([$uid, $birth, $sexe, '0600000000', 'Adresse de démonstration']);
        $patientIds[] = (int) $db->lastInsertId();
        $insertMed->execute([$uid, 'A+', 'Aucune connue']);
    }

    // Weekly availability, Monday to Friday
    $insertDispo = $db->prepare("INSERT INTO disponibilites (id_medecin, jour_semaine, heure_debut, heure_fin) VALUES (?, ?, '09:00', '17:00')");
    foreach ($doctorIds as $docId) {
        foreach (['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'] as $day) {
            $insertDispo->execute([$docId, $day]);
        }
    }

    // Appointments: every patient sees the general practitioner, plus random others
    $insertRdv = $db->prepare("INSERT INTO rendezvous (id_patient, id_medecin, date_rdv, heure_rdv, motif, statut) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($patientIds as $i => $patId) {
        $insertRdv->execute([$patId, $doctorIds[0], date('Y-m-d', strtotime('+' . ($i + 2) . ' days')), '10:00:00', 'Consultation de suivi', 'confirme']);
        $insertRdv->execute([$patId, $doctorIds[0], date('Y-m-d', strtotime('-' . ($i + 10) . ' days')), '15:00:00', 'Bilan annuel', 'termine']);
    }
    $statuses = ['confirme', 'en_attente', 'termine', 'annule'];
    for ($i = 0; $i < 20; $i++) {
        $insertRdv->execute([
            $patientIds[array_rand($patientIds)],
            $doctorIds[array_rand($doctorIds)],
            date('Y-m-d', strtotime((random_int(0, 1) ? '+' : '-') . random_int(1, 60) . ' days')),
            sprintf('%02d:%s:00', random_int(9, 16), random_int(0, 1) ? '00' : '30'),
            'Consultation',
            $statuses[array_rand($statuses)],
        ]);
    }

    // Forum
    $db->prepare("INSERT INTO questions (id_patient, title, content, specialty) VALUES (?, ?, ?, ?)")
        ->execute([$patientIds[0], 'Maux de tête fréquents', "J'ai mal à la tête depuis trois jours, que faire ?", 'Médecine générale']);
    $db->prepare("INSERT INTO answers (id_question, id_medecin, content) VALUES (?, ?, ?)")
        ->execute([(int) $db->lastInsertId(), $doctorIds[0], 'Reposez-vous, hydratez-vous et consultez si cela persiste.']);
} catch (PDOException $e) {
    fwrite(STDERR, 'Seeding failed: ' . $e->getMessage() . "\n");
    exit(1);
}

echo "Demo data created.\n";
echo "Accounts: admin@example.com, medecin@example.com, patient@example.com (and a few more)\n";
echo "Password for all demo accounts: $password\n";
