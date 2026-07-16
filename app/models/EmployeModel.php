<?php
namespace App\Models;

use PDO;

class EmployeModel {
    protected $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllEmployes() {
        $query = "SELECT e.*, p.titre as poste, u.nom, u.genre_id , u.prenom, u.email, u.telephone, u.photo, 
                d.nom as departement_nom, tu.libelle as type_utilisateur, tu.id as type_utilisateur_id,
                CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM affiliations_organisme ao 
                        WHERE ao.employe_id = e.id 
                        AND ao.statut_affiliation_id IN (SELECT id FROM statuts_affiliation WHERE libelle = 'Actif')
                    ) THEN 1 
                    ELSE 0 
                END as est_affilie
                FROM employes e 
                JOIN utilisateurs u ON e.utilisateur_id = u.id 
                JOIN types_utilisateurs tu ON u.type_utilisateur_id = tu.id
                JOIN postes p ON e.poste_id = p.id
                LEFT JOIN departements d ON e.departement_id = d.id 
                ORDER BY u.nom, u.prenom";
        $stmt = $this->db->prepare($query);
        $stmt->execute(); 
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getOrganismesSociaux() {
        $query = "SELECT id, nom, type_organisme FROM organismes_sociaux";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function creerAffiliation($employeId, $organismeId) {
        // Vérifier si l'affiliation existe déjà
        $checkQuery = "SELECT id FROM affiliations_organisme 
                    WHERE employe_id = ? AND organisme_id = ?";
        $checkStmt = $this->db->prepare($checkQuery);
        $checkStmt->execute([$employeId, $organismeId]);
        
        if ($checkStmt->fetch()) {
            // Affiliation existe déjà
            return true;
        }

        // Générer un numéro d'affiliation
        $numeroAffiliation = $this->genererNumeroAffiliation($employeId, $organismeId);
        
        // Créer l'affiliation (statut_affiliation_id = 1 pour "Actif")
        $query = "INSERT INTO affiliations_organisme 
                (employe_id, organisme_id, numero_affiliation, date_affiliation, statut_affiliation_id) 
                VALUES (?, ?, ?, CURDATE(), 1)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$employeId, $organismeId, $numeroAffiliation]);
    }

    private function genererNumeroAffiliation($employeId, $organismeId) {
        // Format: ORG{organisme_id}-EMP{employe_id}-{timestamp}
        $timestamp = time();
        return "ORG{$organismeId}-EMP{$employeId}-{$timestamp}";
    }   

    public function getEmployeById($id) {
        try {
            $query = "SELECT e.*, u.nom, u.prenom, u.email, u.telephone, u.photo, u.genre_id,
                    d.nom as departement_nom, d.id as departement_id, tu.libelle as type_utilisateur
                    FROM employes e 
                    JOIN utilisateurs u ON e.utilisateur_id = u.id 
                    JOIN types_utilisateurs tu ON u.type_utilisateur_id = tu.id
                    LEFT JOIN departements d ON e.departement_id = d.id 
                    WHERE e.id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
            
        } catch (\Exception $e) {
            // Log l'erreur silencieusement
            return false;
        }
    }

    public function assignerATousLesOrganismes($employeId) {
        try {
            // Récupérer tous les organismes sociaux
            $organismes = $this->getOrganismesSociaux();
            
            if (empty($organismes)) {
                throw new \Exception("Aucun organisme social trouvé");
            }

            // Pour chaque organisme, créer une affiliation
            foreach ($organismes as $organisme) {
                $this->creerAffiliation($employeId, $organisme['id']);
            }

            return true;

        } catch (\Exception $e) {
            return false;
        }
    }

    public function createEmploye($data) {
        // D'abord créer l'utilisateur
        $userQuery = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, genre_id, telephone, photo, type_utilisateur_id) 
                      VALUES (:nom, :prenom, :email, :mot_de_passe, :genre_id, :telephone, :photo, :type_utilisateur_id)";
        $userStmt = $this->db->prepare($userQuery);
        $userStmt->bindParam(':nom', $data['nom']);
        $userStmt->bindParam(':prenom', $data['prenom']);
        $userStmt->bindParam(':email', $data['email']);
        $userStmt->bindParam(':mot_de_passe', $data['mot_de_passe']);
        $userStmt->bindParam(':genre_id', $data['genre_id'], \PDO::PARAM_INT);
        $userStmt->bindParam(':telephone', $data['telephone']);
        $userStmt->bindParam(':photo', $data['photo']);
        $userStmt->bindParam(':type_utilisateur_id', $data['type_utilisateur_id'], \PDO::PARAM_INT);
        
        if ($userStmt->execute()) {
            $user_id = $this->db->lastInsertId();
            
            // Ensuite créer l'employé
            $employeQuery = "INSERT INTO employes (utilisateur_id, date_embauche, departement_id) 
                             VALUES (:utilisateur_id, :date_embauche, :departement_id)";
            $employeStmt = $this->db->prepare($employeQuery);
            $employeStmt->bindParam(':utilisateur_id', $user_id, \PDO::PARAM_INT);
            $employeStmt->bindParam(':date_embauche', $data['date_embauche']);
            $employeStmt->bindParam(':departement_id', $data['departement_id'], \PDO::PARAM_INT);
            
            return $employeStmt->execute();
        }
        
        return false;
    }

    public function updateEmploye($id, $data) {
        // Récupérer l'utilisateur_id de l'employé
        $query = "SELECT utilisateur_id FROM employes WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $employe = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$employe) return false;
        
        // Mettre à jour l'utilisateur
        $userQuery = "UPDATE utilisateurs 
                      SET nom = :nom, prenom = :prenom, email = :email, 
                          genre_id = :genre_id, telephone = :telephone, 
                          photo = :photo, type_utilisateur_id = :type_utilisateur_id
                      WHERE id = :user_id";
        $userStmt = $this->db->prepare($userQuery);
        $userStmt->bindParam(':nom', $data['nom']);
        $userStmt->bindParam(':prenom', $data['prenom']);
        $userStmt->bindParam(':email', $data['email']);
        $userStmt->bindParam(':genre_id', $data['genre_id'], \PDO::PARAM_INT);
        $userStmt->bindParam(':telephone', $data['telephone']);
        $userStmt->bindParam(':photo', $data['photo']);
        $userStmt->bindParam(':type_utilisateur_id', $data['type_utilisateur_id'], \PDO::PARAM_INT);
        $userStmt->bindParam(':user_id', $employe['utilisateur_id'], \PDO::PARAM_INT);
        
        if ($userStmt->execute()) {
            // Mettre à jour l'employé
            $employeQuery = "UPDATE employes 
                             SET date_embauche = :date_embauche, departement_id = :departement_id 
                             WHERE id = :id";
            $employeStmt = $this->db->prepare($employeQuery);
            $employeStmt->bindParam(':date_embauche', $data['date_embauche']);
            $employeStmt->bindParam(':departement_id', $data['departement_id'], \PDO::PARAM_INT);
            $employeStmt->bindParam(':id', $id, \PDO::PARAM_INT);
            
            return $employeStmt->execute();
        }
        
        return false;
    }

    public function deleteEmploye($id) {
        // Récupérer l'utilisateur_id de l'employé
        $query = "SELECT utilisateur_id FROM employes WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $employe = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$employe) return false;
        
        // Supprimer l'employé
        $employeQuery = "DELETE FROM employes WHERE id = :id";
        $employeStmt = $this->db->prepare($employeQuery);
        $employeStmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $employeStmt->execute();
        
        // Supprimer l'utilisateur
        $userQuery = "DELETE FROM utilisateurs WHERE id = :user_id";
        $userStmt = $this->db->prepare($userQuery);
        $userStmt->bindParam(':user_id', $employe['utilisateur_id'], \PDO::PARAM_INT);
        
        return $userStmt->execute();
    }

    public function getDepartements() {
        $query = "SELECT id, nom FROM departements ORDER BY nom";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getGenres() {
        $query = "SELECT id, libelle FROM genres ORDER BY libelle";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getTypesUtilisateurs() {
        $query = "SELECT id, libelle FROM types_utilisateurs WHERE id IN (2, 3) ORDER BY libelle";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}