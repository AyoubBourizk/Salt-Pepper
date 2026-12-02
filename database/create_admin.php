<?php
/**
 * Create the first (primary) administrator account.
 *
 *   php database/create_admin.php
 *
 * Asks for name, email and password on the command line. Never run over HTTP.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script must be run from the command line.\n");
}

require_once __DIR__ . '/../includes/autoload.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

function prompt(string $label, bool $hidden = false): string {
    echo $label;
    if ($hidden && DIRECTORY_SEPARATOR === '/') {
        system('stty -echo');
        $value = trim((string) fgets(STDIN));
        system('stty echo');
        echo "\n";
        return $value;
    }
    return trim((string) fgets(STDIN));
}

$prenom = prompt('Prénom : ');
$nom = prompt('Nom : ');
$email = strtolower(prompt('Email : '));
$password = prompt('Mot de passe : ', true);
$confirm = prompt('Confirmer le mot de passe : ', true);

$errors = [];
if ($prenom === '' || $nom === '') $errors[] = 'Nom et prénom requis.';
if (!isValidEmail($email)) $errors[] = 'Email invalide.';
if (!isValidPassword($password)) $errors[] = PASSWORD_POLICY_MESSAGE;
if ($password !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';
if (!$errors && emailExists($email)) $errors[] = 'Cet email est déjà utilisé.';

if ($errors) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("
    INSERT INTO users (nom, prenom, email, mot_de_passe, role, admin_type, statut)
    VALUES (?, ?, ?, ?, 'admin', 'primary', 'actif')
");
$stmt->execute([$nom, $prenom, $email, password_hash($password, PASSWORD_DEFAULT)]);

echo "Administrateur principal créé : $email\n";
