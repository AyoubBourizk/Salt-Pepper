<?php

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('SPCARE_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();

    // Idle timeout: 1 hour without activity ends the session
    $now = time();
    if (isset($_SESSION['last_activity']) && $now - $_SESSION['last_activity'] > 3600) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_activity'] = $now;

    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

function setUserSession(array $user): void {
    $_SESSION['user_id'] = $user['id'] ?? null;
    $_SESSION['nom'] = $user['nom'] ?? null;
    $_SESSION['prenom'] = $user['prenom'] ?? null;
    $_SESSION['email'] = $user['email'] ?? null;
    $_SESSION['role'] = $user['role'] ?? null;
    $_SESSION['admin_type'] = $user['admin_type'] ?? null;
}

function destroySession(): void {
    $_SESSION = [];

    if (session_id() !== '') {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }
}

function setFlashMessage(string $type, string $message): void {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message,
    ];
}
