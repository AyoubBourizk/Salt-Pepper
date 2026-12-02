<?php
/**
 * Modèle Utilisateur
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/../config/database.php';

class User {
    protected $pdo;

    public function __construct($pdo = null) {
        $this->pdo = $pdo ?: getDBConnection();
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function create($data) {
        $sql = "INSERT INTO users (nom, prenom, email, mot_de_passe, role, statut, date_creation)
                VALUES (:nom, :prenom, :email, :mot_de_passe, :role, :statut, NOW())";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'mot_de_passe' => $data['mot_de_passe'],
            'role' => $data['role'],
            'statut' => $data['statut'] ?? 'en_attente' // Default to pending if not specified
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Récupérer un utilisateur par email
     */
    public function getByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Alias pour compatibilité avec les contrôleurs existants
     */
    public function getUserByEmail($email) {
        return $this->getByEmail($email);
    }

    /**
     * Récupérer un utilisateur par ID
     */
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update($id, $data) {
        $sql = "UPDATE users SET ";
        $params = [];
        $updates = [];

        foreach ($data as $field => $value) {
            if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) {
                throw new InvalidArgumentException("Invalid column name: $field");
            }
            $updates[] = "$field = :$field";
            $params[$field] = $value;
        }

        $updates[] = "date_modification = NOW()";
        $sql .= implode(', ', $updates) . " WHERE id = :id";
        $params['id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Supprimer un utilisateur
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Vérifier si l'email existe
     */
    public function emailExists($email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword($id, $newPassword) {
        $stmt = $this->pdo->prepare("UPDATE users SET mot_de_passe = ?, date_modification = NOW() WHERE id = ?");
        return $stmt->execute([$newPassword, $id]);
    }
}
