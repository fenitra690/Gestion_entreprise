<?php

namespace app\models;

use Flight;

class ProfilModel {
    protected $db;

    // Only one constructor, receives PDO or compatible object
    public function __construct($db) {
        $this->db = $db;
    }
    
   

    public function getAll() {
        $stmt = $this->db->prepare("SELECT profils.id AS pr_id, postes.id AS po_id, postes.titre
FROM profils
JOIN postes ON profils.poste_id = postes.id;
");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllProfils() {
        $sql = "SELECT 
                    pr.id, 
                    po.titre, 
                    d.nom as departement, 
                    po.salaire_min, 
                    po.salaire_max,
                    pr.date_limite,
                    nu.libelle as niveau_urgence
                FROM profils pr
                JOIN postes po ON po.id = pr.poste_id
                JOIN departements d ON d.id = po.departement_id
                LEFT JOIN niveau_urgences nu ON nu.id = pr.niveau_urgence_id
                WHERE pr.date_limite >= CURDATE()";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProfilDetails($id) {
        $sql = "SELECT 
                    pr.*,
                    po.titre, 
                    po.description as description_poste,
                    d.nom as departement,
                    d.description as description_departement,
                    po.salaire_min, 
                    po.salaire_max,
                    sp.libelle as statut_poste,
                    nu.libelle as niveau_urgence,
                    g.libelle as genre,
                    td.libelle as type_diplome,
                    f.libelle as filiere
                FROM profils pr
                JOIN postes po ON po.id = pr.poste_id
                JOIN departements d ON d.id = po.departement_id
                JOIN statuts_poste sp ON sp.id = po.statut_poste_id
                LEFT JOIN niveau_urgences nu ON nu.id = pr.niveau_urgence_id
                LEFT JOIN genres g ON g.id = pr.genre_id
                LEFT JOIN types_diplomes td ON td.id = pr.type_diplome_id
                LEFT JOIN filieres f ON f.id = pr.filiere_id
                WHERE pr.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getProfilCompetences($id) {
        $sql = "SELECT 
                    c.libelle, 
                    pc.est_obligatoire
                FROM profils_competences pc
                JOIN competences c ON c.id = pc.competence_id
                WHERE pc.profil_id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
?>
