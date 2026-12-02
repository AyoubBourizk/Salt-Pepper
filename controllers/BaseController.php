<?php
/**
 * Base Controller
 * Classe de base pour tous les contrôleurs
 */

require_once __DIR__ . '/../includes/helpers.php'; // Ensure helpers are available

class BaseController {
    protected function render($viewPath, $data = [], $layout = 'main') {
        // Adapt relative paths used in existing controllers (e.g. '../views/admin/dashboard.php')
        // The global view() expects 'admin/dashboard'
        $viewName = str_replace(['../views/', '.php'], '', $viewPath);
        view($viewName, $data, $layout);
    }

    protected function redirect($url) {
        redirect($url);
    }

    protected function isPOST() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isGET() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    protected function setFlash($type, $message) {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    protected function getFlash() {
        if (isset($_SESSION['flash_message'])) {
            $flash = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $flash;
        }
        return null;
    }
}
