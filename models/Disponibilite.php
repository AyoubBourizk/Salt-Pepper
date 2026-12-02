<?php
/**
 * Modèle Disponibilite - Gestion des disponibilités des médecins
 * Portail Médical - Gestion des Rendez-vous
 */

class Disponibilite {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Créer une nouvelle disponibilité
     */
    public function create($data) {
        $sql = "INSERT INTO disponibilites (id_medecin, jour_semaine, heure_debut, heure_fin, date_specifique) 
                VALUES (:id_medecin, :jour_semaine, :heure_debut, :heure_fin, :date_specifique)";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->execute([
            ':id_medecin' => $data['id_medecin'],
            ':jour_semaine' => $data['jour_semaine'] ?? null,
            ':heure_debut' => $data['heure_debut'],
            ':heure_fin' => $data['heure_fin'],
            ':date_specifique' => $data['date_specifique'] ?? null
        ]);
        
        return $this->conn->lastInsertId();
    }
    
    /**
     * Obtenir une disponibilité par son ID
     */
    public function getDisponibiliteById($id) {
        $sql = "SELECT d.*, m.specialite, u.nom as medecin_nom, u.prenom as medecin_prenom
                FROM disponibilites d
                INNER JOIN medecins m ON d.id_medecin = m.id
                INNER JOIN users u ON m.id_user = u.id
                WHERE d.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les disponibilités d'un médecin
     */
    public function getDisponibilitesByMedecin($id_medecin, $date = null) {
        $sql = "SELECT * FROM disponibilites 
                WHERE id_medecin = :id_medecin";
        
        $params = [':id_medecin' => $id_medecin];
        
        if ($date) {
            $sql .= " AND (date_specifique = :date OR date_specifique IS NULL)";
            $params[':date'] = $date;
        } else {
            $sql .= " AND date_specifique IS NULL";
        }
        
        $sql .= " ORDER BY jour_semaine, heure_debut";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Mettre à jour une disponibilité
     */
    public function update($id, $data) {
        $allowedFields = ['jour_semaine', 'heure_debut', 'heure_fin', 'date_specifique'];
        $updates = [];
        $params = [':id' => $id];
        
        foreach ($data as $field => $value) {
            if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) {
                throw new InvalidArgumentException("Invalid column name: $field");
            }
            if (in_array($field, $allowedFields)) {
                $updates[] = "$field = :$field";
                $params[":$field"] = $value;
            }
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $sql = "UPDATE disponibilites SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Supprimer une disponibilité
     */
    public function delete($id) {
        $sql = "DELETE FROM disponibilites WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Obtenir les créneaux disponibles pour un médecin à une date donnée
     * @param int $id_medecin ID du médecin
     * @param string $date Date au format Y-m-d
     * @param int $duree Durée de consultation en minutes (défaut: 30)
     * @return array Liste des créneaux disponibles
     */
    public function getCreneauxDisponibles($id_medecin, $date, $duree = 30) {
        // Vérifier que la date est valide
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return [];
        }
        
        // Obtenir le jour de la semaine (0 = dimanche, 1 = lundi, etc.)
        $jourNum = date('w', $timestamp);
        // Convertir en format français (lundi = 1, dimanche = 0)
        $joursFr = [
            1 => 'lundi',
            2 => 'mardi',
            3 => 'mercredi',
            4 => 'jeudi',
            5 => 'vendredi',
            6 => 'samedi',
            0 => 'dimanche'
        ];
        $jourSemaineFr = $joursFr[$jourNum] ?? null;
        
        // Obtenir les disponibilités du médecin pour cette date
        $disponibilites = $this->getDisponibilitesByMedecin($id_medecin, $date);
        
        // Filtrer les disponibilités pour ce jour
        $disponibilitesJour = [];
        foreach ($disponibilites as $dispo) {
            if ($dispo['date_specifique'] === $date || 
                ($dispo['date_specifique'] === null && $dispo['jour_semaine'] === $jourSemaineFr)) {
                $disponibilitesJour[] = $dispo;
            }
        }
        
        // Obtenir les rendez-vous déjà pris pour ce jour
        $sqlRdv = "SELECT heure_rdv FROM rendezvous 
                   WHERE id_medecin = :id_medecin 
                   AND date_rdv = :date 
                   AND statut NOT IN ('annule', 'termine')";
        $stmtRdv = $this->conn->prepare($sqlRdv);
        $stmtRdv->execute([':id_medecin' => $id_medecin, ':date' => $date]);
        $rdvPris = $stmtRdv->fetchAll(PDO::FETCH_COLUMN);
        
        // Générer les créneaux disponibles
        $creneaux = [];
        foreach ($disponibilitesJour as $dispo) {
            $heureDebut = strtotime($dispo['heure_debut']);
            $heureFin = strtotime($dispo['heure_fin']);
            
            $heureCourante = $heureDebut;
            while ($heureCourante + ($duree * 60) <= $heureFin) {
                $creneauHeure = date('H:i', $heureCourante);
                
                // Vérifier si le créneau n'est pas déjà pris
                if (!in_array($creneauHeure, $rdvPris)) {
                    $creneaux[] = [
                        'heure' => $creneauHeure,
                        'heure_debut' => $creneauHeure,
                        'heure_fin' => date('H:i', $heureCourante + ($duree * 60))
                    ];
                }
                
                $heureCourante += ($duree * 60);
            }
        }
        
        return $creneaux;
    }
    
    /**
     * Vérifier si un créneau est dans les disponibilités d'un médecin
     */
    public function isCreneauDansDisponibilite($id_medecin, $date, $heure) {
        $jourSemaine = strtolower(date('l', strtotime($date)));
        $joursFr = [
            'monday' => 'lundi',
            'tuesday' => 'mardi',
            'wednesday' => 'mercredi',
            'thursday' => 'jeudi',
            'friday' => 'vendredi',
            'saturday' => 'samedi',
            'sunday' => 'dimanche'
        ];
        $jourSemaineFr = $joursFr[$jourSemaine] ?? null;
        
        $disponibilites = $this->getDisponibilitesByMedecin($id_medecin, $date);
        
        $heureTime = strtotime($heure);
        
        foreach ($disponibilites as $dispo) {
            if (($dispo['date_specifique'] === $date || 
                 ($dispo['date_specifique'] === null && $dispo['jour_semaine'] === $jourSemaineFr))) {
                
                $heureDebut = strtotime($dispo['heure_debut']);
                $heureFin = strtotime($dispo['heure_fin']);
                
                if ($heureTime >= $heureDebut && $heureTime < $heureFin) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Supprimer toutes les disponibilités d'un médecin
     */
    public function deleteByMedecin($id_medecin) {
        $sql = "DELETE FROM disponibilites WHERE id_medecin = :id_medecin";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([':id_medecin' => $id_medecin]);
    }
}

