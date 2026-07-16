<?php 
namespace App\Models;

use Flight;

class DepartementModel {
    protected $db;

    public function __construct($db) {
        $this->db = $db; 
    }

    public function getAllDepartementsName() {
        $sql = "SELECT nom FROM departements";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

     public function getAllDepartements() {
        $query = "SELECT d.*, CONCAT(u.prenom, ' ', u.nom) as responsable_nom 
                  FROM departements d 
                  LEFT JOIN employes e ON d.responsable_id = e.id 
                  LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id 
                  ORDER BY d.nom";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getDepartementById($id) {
        $query = "SELECT d.*, CONCAT(u.prenom, ' ', u.nom) as responsable_nom 
                  FROM departements d 
                  LEFT JOIN employes e ON d.responsable_id = e.id 
                  LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id 
                  WHERE d.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function createDepartement($nom, $description, $responsable_id = null) {
        $query = "INSERT INTO departements (nom, description, responsable_id) 
                  VALUES (:nom, :description, :responsable_id)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':responsable_id', $responsable_id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateDepartement($id, $nom, $description, $responsable_id = null) {
        $query = "UPDATE departements 
                  SET nom = :nom, description = :description, responsable_id = :responsable_id 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':responsable_id', $responsable_id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteDepartement($id) {
        $query = "DELETE FROM departements WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getResponsables() {
        $query = "SELECT e.id, CONCAT(u.prenom, ' ', u.nom) as nom 
                  FROM employes e 
                  JOIN utilisateurs u ON e.utilisateur_id = u.id 
                  ORDER BY u.nom, u.prenom";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

}

?>