<?php
/**
 * Fonctions d'authentification
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/helpers.php';

const PASSWORD_POLICY_MESSAGE = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';

/**
 * Déconnecter l'utilisateur
 */
function logout() {
    destroySession();
    // New, empty session just to carry the flash message
    session_start();
    setFlashMessage('success', 'Vous avez été déconnecté avec succès.');
    redirect('/login');
}

/**
 * Final step of a successful login: fresh session id (prevents session fixation)
 * and user data in the session.
 */
function loginUser(array $user): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    unset($_SESSION['2fa_user_id'], $_SESSION['csrf_token']);
    setUserSession([
        'id' => $user['id'],
        'nom' => $user['nom'],
        'prenom' => $user['prenom'],
        'email' => $user['email'],
        'role' => $user['role'],
        'admin_type' => $user['admin_type'] ?? null,
    ]);
}

/**
 * Vérifier si l'email existe déjà
 */
function emailExists($email) {
    $db = Database::getInstance()->getConnection();
    $userModel = new User($db);
    
    return $userModel->getUserByEmail($email) !== false;
}

/**
 * Générer un mot de passe hashé
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Valider le format de l'email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valider la force du mot de passe
 */
function isValidPassword($password) {
    // Au moins 8 caractères, une majuscule, une minuscule, un chiffre
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

