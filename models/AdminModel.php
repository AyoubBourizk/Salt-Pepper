<?php
/**
 * Modèle Administrateur
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/../config/database.php';

class AdminModel {
    private $pdo;

    public function __construct() {
        $this->pdo = getDBConnection();
    }

    /**
     * Récupère les statistiques principales pour le dashboard
     */
    public function getStatistics() {
        $stats = [];

        // Total patients
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM patients");
        $stats['patients'] = $stmt->fetch()['total'];

        // Total médecins
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM medecins");
        $stats['medecins'] = $stmt->fetch()['total'];

        // Total rendez-vous
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM rendezvous");
        $stats['rendezvous'] = $stmt->fetch()['total'];

        // Rendez-vous en attente
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM rendezvous WHERE statut = 'en_attente'");
        $stats['pending'] = $stmt->fetch()['total'];



        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM ordonnances");
        $stats['ordonnances'] = $stmt->fetch()['total'];

        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM messages");
        $stats['messages'] = $stmt->fetch()['total'];

        return $stats;
    }

    public function getAIStats($days = 30) {
        $days = (int)$days;
        if ($days <= 0) { $days = 30; }
        $out = [];
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM audit_logs WHERE event_type = 'ai_assistant_used' AND created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)");
        $out['assistant_used'] = (int)$stmt->fetch()['total'];
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM rendezvous WHERE date_rdv >= DATE_SUB(NOW(), INTERVAL $days DAY)");
        $out['rdv_created'] = (int)$stmt->fetch()['total'];
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM rendezvous WHERE statut = 'annule' AND date_rdv >= DATE_SUB(NOW(), INTERVAL $days DAY)");
        $out['rdv_cancelled'] = (int)$stmt->fetch()['total'];
        return $out;
    }

    public function getFinancialStats() {
        // Total revenue (paid invoices)
        $stmt = $this->pdo->query("SELECT SUM(montant) as total FROM factures WHERE statut = 'paye'");
        $totalRevenue = $stmt->fetch()['total'] ?? 0;

        // Pending revenue
        $stmt = $this->pdo->query("SELECT SUM(montant) as total FROM factures WHERE statut != 'paye'");
        $pendingRevenue = $stmt->fetch()['total'] ?? 0;

        // Recent transactions
        $stmt = $this->pdo->query("SELECT f.*, p.id as patient_id, u.nom, u.prenom 
                                   FROM factures f 
                                   JOIN patients p ON f.patient_id = p.id
                                   JOIN users u ON p.id_user = u.id
                                   ORDER BY f.created_at DESC LIMIT 5");
        $recentTransactions = $stmt->fetchAll();

        return [
            'revenue' => $totalRevenue,
            'pending' => $pendingRevenue,
            'recent' => $recentTransactions
        ];
    }

    /**
     * Génère un rapport mensuel des rendez-vous
     */
    public function getMonthlyReport() {
        $stmt = $this->pdo->prepare("
            SELECT DATE_FORMAT(date_rdv, '%M %Y') as month, COUNT(*) as count
            FROM rendezvous
            WHERE date_rdv >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY YEAR(date_rdv), MONTH(date_rdv)
            ORDER BY date_rdv DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupère la liste des utilisateurs
     */
    /**
     * Récupère les données pour le graphique (Rendez-vous par jour sur 30 jours)
     */
    public function getChartData() {
        $stmt = $this->pdo->query("
            SELECT DATE(date_rdv) as date, COUNT(*) as count
            FROM rendezvous
            WHERE date_rdv >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(date_rdv)
            ORDER BY date_rdv ASC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Récupère la liste des utilisateurs avec recherche
     */
    public function getUsers($search = '', $limit = 50, $offset = 0) {
        $sql = "SELECT u.id, u.nom, u.prenom, u.email, u.role, u.admin_type, u.statut, u.date_creation,
                       (SELECT COUNT(*) FROM patients p 
                        JOIN factures f ON p.id = f.patient_id 
                        WHERE p.id_user = u.id AND f.statut != 'paye') as unpaid_bills,
                       (SELECT SUM(montant) FROM patients p 
                        JOIN factures f ON p.id = f.patient_id 
                        WHERE p.id_user = u.id AND f.statut = 'paye') as total_paid
                FROM users u";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?";
            $searchTerm = '%' . $search . '%';
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }

        $sql .= " ORDER BY u.date_creation DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countUsers($search = '') {
        $sql = "SELECT COUNT(*) FROM users u";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?";
            $searchTerm = '%' . $search . '%';
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /**
     * Modifie le statut d'un utilisateur
     */
    public function updateUserStatus($userId, $status) {
        $stmt = $this->pdo->prepare("UPDATE users SET statut = ? WHERE id = ?");
        return $stmt->execute([$status, $userId]);
    }

    /**
     * Supprime un utilisateur
     */
    public function deleteUser($userId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$userId]) && $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('Delete user failed: ' . $e->getMessage());
            return false;
        }
    }

    // --- Phase 13: Admin Expansion Methods ---

    // Symptoms
    public function getSymptoms() {
        return $this->pdo->query("SELECT * FROM symptoms ORDER BY nom ASC")->fetchAll();
    }
    
    public function addSymptom($data) {
        $stmt = $this->pdo->prepare("INSERT INTO symptoms (nom, description, specialite_recommandee) VALUES (?, ?, ?)");
        return $stmt->execute([$data['name'], $data['description'], $data['recommended_specialty']]);
    }
    
    public function deleteSymptom($id) {
        $stmt = $this->pdo->prepare("DELETE FROM symptoms WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Insurances
    public function getInsurances() {
        // Assuming table 'insurances' exists from Phase 12
        try {
            return $this->pdo->query("SELECT * FROM insurances ORDER BY nom ASC")->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function addInsurance($data) {
        $stmt = $this->pdo->prepare("INSERT INTO insurances (code, nom) VALUES (?, ?)");
        return $stmt->execute([$data['code'], $data['name']]);
    }
    
    public function deleteInsurance($code) {
        $stmt = $this->pdo->prepare("DELETE FROM insurances WHERE code = ?");
        return $stmt->execute([$code]);
    }

    // Forum
    public function getForumPosts() {
        try {
            $sql = "SELECT q.id, q.title AS titre, q.content AS contenu, q.created_at,
                           'published' AS statut, u.id AS user_id, u.nom, u.prenom
                    FROM questions q
                    JOIN patients p ON q.id_patient = p.id
                    JOIN users u ON p.id_user = u.id
                    ORDER BY q.created_at DESC";
            return $this->pdo->query($sql)->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function deleteForumPost($id) {
        // answers are removed by ON DELETE CASCADE
        $stmt = $this->pdo->prepare("DELETE FROM questions WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // System Health
    public function getDBStats() {
        try {
            $stmt = $this->pdo->query("
                SELECT table_schema AS 'db_name', 
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size_mb' 
                FROM information_schema.tables 
                WHERE table_schema = DATABASE() 
                GROUP BY table_schema
            ");
            return $stmt->fetch();
        } catch (Exception $e) {
            return ['size_mb' => 0];
        }
    }

    /**
     * Récupère les rendez-vous récents pour le dashboard
     */
    public function getRecentAppointments($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, 
                   p_u.nom as patient_nom, p_u.prenom as patient_prenom,
                   m_u.nom as medecin_nom, m_u.prenom as medecin_prenom
            FROM rendezvous r
            JOIN patients p ON r.id_patient = p.id
            JOIN users p_u ON p.id_user = p_u.id
            JOIN medecins m ON r.id_medecin = m.id
            JOIN users m_u ON m.id_user = m_u.id
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC
            LIMIT ?
        ");
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Crée un nouveau compte administrateur secondaire
     */
    public function createAdminAccount($data) {
        $sql = "INSERT INTO users (nom, prenom, email, mot_de_passe, role, admin_type, statut) 
                VALUES (?, ?, ?, ?, 'admin', 'secondary', 'actif')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    /**
     * Récupère un utilisateur par ID
     */
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Met à jour le profil de l'administrateur
     */
    public function updateProfile($id, $data) {
        $fields = [];
        $params = [];

        if (isset($data['nom'])) {
            $fields[] = "nom = :nom";
            $params['nom'] = $data['nom'];
        }
        if (isset($data['prenom'])) {
            $fields[] = "prenom = :prenom";
            $params['prenom'] = $data['prenom'];
        }
        if (isset($data['email'])) {
            $fields[] = "email = :email";
            $params['email'] = $data['email'];
        }
        if (isset($data['password'])) {
            $fields[] = "mot_de_passe = :password";
            $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            return false;
        }

        $params['id'] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
}
