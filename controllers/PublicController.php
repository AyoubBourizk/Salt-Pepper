<?php

require_once __DIR__ . '/../includes/autoload.php';

class PublicController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function search() {
        if (!isLoggedIn()) {
            redirect('/login');
        }

        $role = getUserRole();
        $query = trim((string) ($_GET['q'] ?? ''));
        $city = trim((string) ($_GET['city'] ?? ''));
        $insurance = trim((string) ($_GET['insurance'] ?? ''));
        $results = [];

        if ($query || $city) {
            if ($role === 'admin') {
                $stmt = $this->db->prepare("SELECT id, nom, prenom, email, role, statut FROM users WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? LIMIT 100");
                $term = "%$query%";
                $stmt->execute([$term, $term, $term]);
                $results = $stmt->fetchAll();
            } elseif ($role === 'medecin') {
                // Doctors only search among their own patients
                $medecin = (new Medecin($this->db))->getMedecinByUserId(getUserId());
                $stmt = $this->db->prepare("
                    SELECT DISTINCT p.id, u.nom, u.prenom, u.email
                    FROM patients p
                    JOIN users u ON p.id_user = u.id
                    JOIN rendezvous r ON r.id_patient = p.id
                    WHERE r.id_medecin = ? AND (u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?)
                    LIMIT 100
                ");
                $term = "%$query%";
                $stmt->execute([$medecin['id'] ?? 0, $term, $term, $term]);
                $results = $stmt->fetchAll();
            } elseif ($role === 'patient') {
                $sql = "
                    SELECT m.id, m.specialite, m.city, m.adresse_cabinet, u.nom, u.prenom
                    FROM medecins m 
                    JOIN users u ON m.id_user = u.id 
                    WHERE (u.nom LIKE ? OR u.prenom LIKE ? OR m.specialite LIKE ?) AND u.statut = 'actif'
                ";
                $params = ["%$query%", "%$query%", "%$query%"];
                
                if ($city) {
                    $sql .= " AND m.city = ?";
                    $params[] = $city;
                }
                
                if ($insurance) {
                    $sql .= " AND JSON_CONTAINS(m.accepted_insurances, ?)";
                    $params[] = json_encode($insurance);
                }
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
                $results = $stmt->fetchAll();
            }
        }

        // Fetch insurances for filter
        $insurances = $this->db->query("SELECT code, nom FROM insurances ORDER BY nom")->fetchAll();

        view('public/search', [
            'results' => $results,
            'query' => $query,
            'city' => $city,
            'insurance' => $insurance,
            'role' => $role,
            'insurances' => $insurances
        ]);
    }

    public function doctorProfile($params) {
        $id = (int) ($params['id'] ?? ($_GET['id'] ?? 0));

        $medecin = $id ? (new Medecin($this->db))->getById($id) : false;
        $isActive = false;
        if ($medecin) {
            $stmt = $this->db->prepare("SELECT 1 FROM users WHERE id = ? AND statut = 'actif'");
            $stmt->execute([$medecin['id_user']]);
            $isActive = (bool) $stmt->fetchColumn();
        }

        if (!$isActive) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $stmt = $this->db->prepare("
            SELECT r.id, r.rating, r.comment, r.created_at, u.prenom
            FROM reviews r 
            JOIN patients p ON r.id_patient = p.id 
            JOIN users u ON p.id_user = u.id 
            WHERE r.id_medecin = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$id]);
        $reviews = $stmt->fetchAll();

        $avgRating = 0;
        if (count($reviews) > 0) {
            $sum = 0;
            foreach ($reviews as $r) $sum += $r['rating'];
            $avgRating = round($sum / count($reviews), 1);
        }

        view('public/doctor_profile', [
            'medecin' => $medecin,
            'reviews' => $reviews,
            'avgRating' => $avgRating
        ]);
    }

    public function faq() {
        view('public/faq');
    }

    public function help() {
        view('public/help');
    }
    public function contact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf('/contact');
            // Simple logic strictly for demo/prototype purposes
            // In a real app, this would send an email or save to DB
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Votre message a été envoyé avec succès. Nous vous répondrons bientôt.'];
            
            // Redirect back to clean the POST request
            redirect('/contact');
            return;
        }
        view('public/contact');
    }

    public function emergency() {
        view('public/emergency');
    }

    public function privacy() {
        view('public/privacy');
    }
}
