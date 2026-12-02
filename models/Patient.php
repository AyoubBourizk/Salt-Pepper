<?php
/**
 * Modèle Patient
 * Portail Médical - Gestion des Rendez-vous
 */

require_once __DIR__ . '/User.php';

class Patient extends User {
    public function __construct($pdo = null) {
        parent::__construct($pdo);
    }

    /**
     * Créer un patient
     */
    public function createPatient($userId, $data) {
        $sql = "INSERT INTO patients (id_user, date_naissance, sexe, telephone, adresse, numero_securite_sociale)
                VALUES (:id_user, :date_naissance, :sexe, :telephone, :adresse, :numero_securite_sociale)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_user' => $userId,
            'date_naissance' => $data['date_naissance'],
            'sexe' => $data['sexe'],
            'telephone' => $data['telephone'] ?? null,
            'adresse' => $data['adresse'] ?? null,
            'numero_securite_sociale' => $data['numero_securite_sociale'] ?? null
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Récupérer un patient par ID utilisateur
     */
    public function getByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.nom, u.prenom, u.email, u.avatar_url
            FROM patients p
            JOIN users u ON p.id_user = u.id
            WHERE p.id_user = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    /**
     * Mettre à jour les informations du patient
     */
    public function updatePatient($userId, $data) {
        $sql = "UPDATE patients SET ";
        $params = [];
        $updates = [];

        foreach ($data as $field => $value) {
            if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) {
                throw new InvalidArgumentException("Invalid column name: $field");
            }
            $updates[] = "$field = :$field";
            $params[$field] = $value;
        }

        $sql .= implode(', ', $updates) . " WHERE id_user = :id_user";
        $params['id_user'] = $userId;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Récupérer les rendez-vous d'un patient
     */
    public function getAppointments($patientId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, m.nom as medecin_nom, m.prenom as medecin_prenom,
                   med.specialite, med.adresse_cabinet
            FROM rendezvous r
            JOIN medecins med ON r.id_medecin = med.id
            JOIN users m ON med.id_user = m.id
            WHERE r.id_patient = ?
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC
        ");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancelAppointment($appointmentId, $patientId) {
        $stmt = $this->pdo->prepare("
            UPDATE rendezvous
            SET statut = 'annule'
            WHERE id = ? AND id_patient = ? AND statut = 'en_attente'
        ");
        return $stmt->execute([$appointmentId, $patientId]);
    }
    /**
     * Sauvegarder les informations médicales
     */
    public function saveMedicalInfo($userId, $data) {
        $sql = "INSERT INTO medical_info (user_id, groupe_sanguin, allergies, antecedents, traitements_actuels, medecin_traitant, personne_contact, telephone_contact, created_at, updated_at)
                VALUES (:user_id, :groupe_sanguin, :allergies, :antecedents, :traitements_actuels, :medecin_traitant, :personne_contact, :telephone_contact, NOW(), NOW())
                ON DUPLICATE KEY UPDATE 
                groupe_sanguin = VALUES(groupe_sanguin),
                allergies = VALUES(allergies),
                antecedents = VALUES(antecedents),
                traitements_actuels = VALUES(traitements_actuels),
                medecin_traitant = VALUES(medecin_traitant),
                personne_contact = VALUES(personne_contact),
                telephone_contact = VALUES(telephone_contact),
                updated_at = NOW()";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'user_id' => $userId,
            'groupe_sanguin' => $data['groupe_sanguin'] ?? null,
            'allergies' => $data['allergies'] ?? null,
            'antecedents' => $data['antecedents'] ?? null,
            'traitements_actuels' => $data['traitements_actuels'] ?? null,
            'medecin_traitant' => $data['medecin_traitant'] ?? null,
            'personne_contact' => $data['personne_contact'] ?? null,
            'telephone_contact' => $data['telephone_contact'] ?? null
        ]);
    }

    /**
     * Récupérer les informations médicales
     */
    public function getMedicalInfo($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM medical_info WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    /**
     * Récupérer les membres de la famille
     */
    public function getFamilyMembers($primaryAccountId) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.nom, u.prenom, u.email, u.avatar_url 
            FROM patients p 
            JOIN users u ON p.id_user = u.id 
            WHERE p.primary_account_id = ?
        ");
        $stmt->execute([$primaryAccountId]);
        return $stmt->fetchAll();
    }

    /**
     * Créer un sous-compte (membre de la famille sans login indépendant par défaut)
     * Note: In this simplified version, we create a user entry with a generated email/placeholder
     */
    public function createSubAccount($primaryAccountId, $data) {
        // 1. Create a user row WITHOUT login access: placeholder address, random
        // unknown password and inactive status. The primary account manages it.
        $email = 'family_' . bin2hex(random_bytes(8)) . '@family.invalid';

        $sqlUser = "INSERT INTO users (nom, prenom, email, mot_de_passe, role, statut, date_creation)
                    VALUES (:nom, :prenom, :email, :password, 'patient', 'inactif', NOW())";
        $stmtUser = $this->pdo->prepare($sqlUser);
        $stmtUser->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $email,
            'password' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
        ]);
        $userId = $this->pdo->lastInsertId();

        // 2. Create Patient linked to primary
        $sqlPatient = "INSERT INTO patients (id_user, date_naissance, sexe, primary_account_id, relationship) 
                       VALUES (:id_user, :date_naissance, :sexe, :primary_account_id, :relationship)";
        $stmtPatient = $this->pdo->prepare($sqlPatient);
        $stmtPatient->execute([
            'id_user' => $userId,
            'date_naissance' => $data['date_naissance'],
            'sexe' => $data['sexe'],
            'primary_account_id' => $primaryAccountId,
            'relationship' => $data['relationship']
        ]);

        return $userId;
    }
}
