<?php

/**
 * Fonctions utilitaires diverses
 * Portail Médical - Gestion des Rendez-vous
 */

/**
 * URL path under which the application is served, without trailing slash
 * (e.g. "/php" for http://localhost/php, "" when served from the web root).
 * Taken from APP_URL when set, otherwise derived from the document root.
 */
function basePath(): string {
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $appUrl = $_ENV['APP_URL'] ?? getenv('APP_URL') ?: '';
    if ($appUrl !== '') {
        $path = parse_url($appUrl, PHP_URL_PATH) ?? '';
        return $base = rtrim($path, '/');
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(__DIR__ . '/..');
    if ($docRoot && $appRoot && stripos($appRoot, $docRoot) === 0) {
        $path = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        return $base = rtrim('/' . ltrim($path, '/'), '/');
    }

    return $base = '';
}

/**
 * Build an application URL from an internal path ("/dashboard/patient").
 */
function url(string $path = '/'): string {
    return basePath() . '/' . ltrim($path, '/');
}

/**
 * Public URL of a stored file path (avatar, asset). Handles legacy values
 * stored with the old hard-coded "/php/" prefix.
 */
function asset(?string $path): string {
    if ($path === null || $path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $path = preg_replace('#^/php/#', '/', $path);
    return url($path);
}

/**
 * Escape a value for HTML output.
 */
function e($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect to an internal path. Absolute or protocol-relative URLs are
 * refused so user-supplied values can never cause an open redirect.
 */
function redirect($url) {
    $url = (string) $url;

    if (!isSafeRedirectPath($url)) {
        $url = '/';
    }

    // Accept legacy "/php/..." and "foo.php" style targets
    $url = preg_replace('#^/php(/|$)#', '/', $url);

    header('Location: ' . url($url));
    exit();
}

/**
 * True when $url is a relative, same-site path (no scheme, no host).
 */
function isSafeRedirectPath(string $url): bool {
    if ($url === '' || preg_match('/[\r\n]/', $url)) {
        return false;
    }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
        return false; // http:, https:, javascript:, data: ...
    }
    if (strpos($url, '//') === 0 || strpos($url, '\\') !== false) {
        return false; // protocol-relative or backslash tricks
    }
    return true;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);

        $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert $alertClass alert-dismissible fade show' role='alert'>";
        echo htmlspecialchars($flash['message']);
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
    }
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return "<input type='hidden' name='csrf_token' value='" . csrfToken() . "'>";
}

/**
 * Check a submitted CSRF token against the session token (one token per session,
 * so several open tabs and AJAX calls keep working).
 */
function verifyCSRFToken($token) {
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Abort a POST request whose CSRF token is missing or wrong.
 * Sets a flash message and redirects to $fallback.
 */
function requireCsrf(string $fallback = '/'): void {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Session expirée ou invalide. Veuillez réessayer.');
        redirect($fallback);
    }
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash_message'] = ['type' => $type, 'message' => $message];
}

/**
 * Validate an uploaded file by its real content (finfo), then move it to
 * $targetDir under a random name. Returns the stored file name.
 *
 * @param array $file      one entry of $_FILES
 * @param array $allowed   map of MIME type => extension
 * @param int   $maxBytes  maximum size
 * @throws RuntimeException with a user-safe message
 */
function storeUpload(array $file, array $allowed, string $targetDir, int $maxBytes = 5242880): string {
    if (!isset($file['error']) || is_array($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Erreur lors du téléversement du fichier.');
    }
    if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
        throw new RuntimeException('Fichier trop volumineux (max ' . round($maxBytes / 1048576) . ' Mo).');
    }

    // @: an unreadable file (e.g. locked by an antivirus) simply counts as an invalid upload
    $mime = is_file($file['tmp_name']) ? @(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : false;
    if ($mime === false) {
        throw new RuntimeException('Fichier illisible ou invalide.');
    }
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Type de fichier non supporté (' . strtoupper(implode(', ', array_unique($allowed))) . ' uniquement).');
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        throw new RuntimeException('Impossible de créer le dossier de destination.');
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $dest = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $name;

    $moved = is_uploaded_file($file['tmp_name'])
        ? move_uploaded_file($file['tmp_name'], $dest)
        : (PHP_SAPI === 'cli' && rename($file['tmp_name'], $dest)); // CLI = unit tests only

    if (!$moved) {
        throw new RuntimeException('Erreur lors de la sauvegarde du fichier.');
    }
    return $name;
}

const IMAGE_MIME_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

const DOCUMENT_MIME_TYPES = [
    'application/pdf' => 'pdf',
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
];

/**
 * Directory for private files (medical documents, lab results), never served directly.
 */
function storagePath(string $sub = ''): string {
    return __DIR__ . '/../storage' . ($sub !== '' ? '/' . trim($sub, '/') : '');
}

function appEnv(): string {
    return $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'production';
}

// sendMail(): SMTP (PHPMailer), logs/email.log in local mode, or mail()
require_once __DIR__ . '/mailer.php';

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}


function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

function getElapsedTime($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->d > 0) {
        return $diff->d . ' jours';
    } elseif ($diff->h > 0) {
        return $diff->h . ' heures';
    } elseif ($diff->i > 0) {
        return $diff->i . ' minutes';
    } else {
        return 'À l\'instant';
    }
}


function view($path, $data = [], $layout = 'main') {
    extract($data);
    $viewFile = __DIR__ . '/../views/' . $path . '.php';
    
    if (file_exists($viewFile)) {
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        
        if ($layout) {
            require __DIR__ . '/../views/layouts/' . $layout . '.php';
        } else {
            echo $content;
        }
    } else {
        trigger_error("View $path not found", E_USER_ERROR);
    }
}

function requireRole($role) {
    if (!isLoggedIn()) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Veuillez vous connecter pour accéder au portail.'];
        redirect('/login');
    }
    $current = getUserRole();
    if ($current !== $role) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Accès refusé.'];
        switch ($current) {
            case 'admin':
                redirect('/dashboard/admin');
                break;
            case 'medecin':
                redirect('/dashboard/medecin');
                break;
            case 'patient':
                redirect('/dashboard/patient');
                break;
            default:
                redirect('/login');
        }
    }
}

function isValidDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

function isValidTime($time) {
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time) === 1;
}

function isValidRendezVousDate($date) {
    if (!isValidDate($date)) return false;
    return strtotime($date) >= strtotime(date('Y-m-d'));
}
