<?php

require_once __DIR__ . '/../includes/autoload.php';

class HomeController {
    public function index() {
        if (isLoggedIn()) {
            $role = getUserRole();
            $userId = getUserId();
            
            // Fetch basic user info for the welcome message
            // Assuming DB connection is available via singleton or we create a model instance
            // Ideally existing helpers or minimal query.
            // Let's use a quick query since we don't have dependency injection here easily without refactoring constructor
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT nom, prenom FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            view('home/connected', [
                'user' => $user,
                'role' => $role
            ]);
            return;
        }
        
        view('home/index');
    }
    public function landing() {
        $this->index();
    }
}
