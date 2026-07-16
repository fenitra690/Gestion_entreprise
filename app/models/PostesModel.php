<?php

namespace app\models;

use Flight;

class PostesModel {
    protected $db;

    // Only one constructor, receives PDO or compatible object
    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM postes");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getCandidatIdByCandidatureId($candidature_id) {
    $sql = "SELECT candidat_id FROM candidatures WHERE id = :candidature_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':candidature_id' => $candidature_id]);
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $result ? $result['candidat_id'] : null;
}

    
    public function getAllAvalablePostes() {
        $stmt = $this->db->prepare("SELECT * FROM postes WHERE statut_poste_id IS NULL");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllPostes() {
        $query = "SELECT p.*, d.nom as departement_nom, sp.libelle as statut_nom 
                  FROM postes p 
                  LEFT JOIN departements d ON p.departement_id = d.id 
                  LEFT JOIN statuts_poste sp ON p.statut_poste_id = sp.id 
                  ORDER BY p.titre";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPosteById($id) {
        $query = "SELECT p.*, d.nom as departement_nom, sp.libelle as statut_nom 
                  FROM postes p 
                  LEFT JOIN departements d ON p.departement_id = d.id 
                  LEFT JOIN statuts_poste sp ON p.statut_poste_id = sp.id 
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    } 

    public function createPoste($titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration = null) {
        $query = "INSERT INTO postes (titre, description, departement_id, salaire_min, salaire_max, statut_poste_id, date_expiration) 
                  VALUES (:titre, :description, :departement_id, :salaire_min, :salaire_max, :statut_poste_id, :date_expiration)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':departement_id', $departement_id, \PDO::PARAM_INT);
        $stmt->bindParam(':salaire_min', $salaire_min);
        $stmt->bindParam(':salaire_max', $salaire_max);
        $stmt->bindParam(':statut_poste_id', $statut_poste_id, \PDO::PARAM_INT);
        $stmt->bindParam(':date_expiration', $date_expiration);
        return $stmt->execute();
    }

    public function updatePoste($id, $titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration = null) {
        $query = "UPDATE postes 
                  SET titre = :titre, description = :description, departement_id = :departement_id, 
                      salaire_min = :salaire_min, salaire_max = :salaire_max, 
                      statut_poste_id = :statut_poste_id, date_expiration = :date_expiration 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':departement_id', $departement_id, \PDO::PARAM_INT);
        $stmt->bindParam(':salaire_min', $salaire_min);
        $stmt->bindParam(':salaire_max', $salaire_max);
        $stmt->bindParam(':statut_poste_id', $statut_poste_id, \PDO::PARAM_INT);
        $stmt->bindParam(':date_expiration', $date_expiration);
        return $stmt->execute();
    }

    public function deletePoste($id) {
        $query = "DELETE FROM postes WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getDepartements() {
        $query = "SELECT id, nom FROM departements ORDER BY nom";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getStatutsPoste() {
        $query = "SELECT id, libelle FROM statuts_poste ORDER BY libelle";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
}