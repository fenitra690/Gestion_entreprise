<?php
namespace App\Models;

use Flight;

class AdminModel {
    public $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function getDashboardStats() {
        return [
            'total_departements' => $this->getCount('departements'),
            'total_postes' => $this->getCount('postes'),
            'total_employes' => $this->getCount('employes'),
            'total_candidats' => $this->getCount('candidats'),
            'postes_attente_validation' => $this->getCountWhere('postes', 'statut_poste_id = 4'),
            'recrutements_attente_validation' => $this->getCountWhere('contrats_essai', 'statut_contrat_id = 1'),
            'annonces_attente_validation' => $this->getCountAnnoncesEnAttente(),
            'recent_activities' => $this->getRecentActivities() 
        ];
    }

    public function getRecentActivities() {
    $sql = "SELECT 
                ca.id,
                ca.date_candidature,
                u.nom as candidat_nom,
                u.prenom as candidat_prenom,
                p.titre as poste_titre,
                d.nom as departement_nom,
                sc.libelle as statut
            FROM candidatures ca
            LEFT JOIN candidats cand ON ca.candidat_id = cand.id
            LEFT JOIN utilisateurs u ON cand.utilisateur_id = u.id
            LEFT JOIN postes p ON ca.poste_id = p.id
            LEFT JOIN departements d ON p.departement_id = d.id
            LEFT JOIN statuts_candidature sc ON ca.statut_candidature_id = sc.id
            ORDER BY ca.date_candidature DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
    
    private function getCountAnnoncesEnAttente() {
        $sql = "SELECT COUNT(*) as count FROM profils AS p
        JOIN postes AS po ON po.id = p.poste_id WHERE po.statut_poste_id = '3'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }

    private function getCount($table) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getCountWhere($table, $condition) {
        $sql = "SELECT COUNT(*) as count FROM $table WHERE $condition";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count']; 
    }
    
    public function getAllDepartements() {
        $sql = "SELECT d.*, u.nom as responsable_nom, u.prenom as responsable_prenom 
                FROM departements d 
                LEFT JOIN employes e ON d.responsable_id = e.id 
                LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id 
                ORDER BY d.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllPostes() {
        $sql = "SELECT p.*, d.nom as departement_nom, s.libelle as statut_libelle 
                FROM postes p 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN statuts_poste s ON p.statut_poste_id = s.id 
                ORDER BY p.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllEmployes() {
        $sql = "SELECT e.*, u.nom, u.prenom, u.email, u.telephone, 
                       p.titre as poste_titre, d.nom as departement_nom,
                       s.libelle as statut_libelle
                FROM employes e 
                LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id 
                LEFT JOIN postes p ON e.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN employes_statut_historique est ON e.id = est.employe_id
                LEFT JOIN statuts_employe s ON est.statut_employe_id = s.id 
                ORDER BY e.date_embauche DESC";
         
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllAnnonces() {
        $sql = "SELECT pr.*, p.titre as poste_titre, d.nom as departement_nom,
                       n.libelle as niveau_urgence, td.libelle as type_diplome,
                       f.libelle as filiere
                FROM profils pr 
                LEFT JOIN postes p ON pr.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN niveau_urgences n ON pr.niveau_urgence_id = n.id 
                LEFT JOIN types_diplomes td ON pr.type_diplome_id = td.id 
                LEFT JOIN filieres f ON pr.filiere_id = f.id 
                ORDER BY pr.date_limite DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllTestsWithQuestions() {
        $sql = "SELECT t.*, po.titre as profil_titre, COUNT(q.id) as nombre_questions
                FROM tests_qcm t 
                LEFT JOIN profils p ON t.profil_id = p.id
                LEFT JOIN postes po ON p.poste_id = po.id 
                LEFT JOIN questions_qcm q ON t.id = q.test_id 
                GROUP BY t.id 
                ORDER BY t.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $tests = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        foreach ($tests as &$test) {
            $test['questions'] = $this->getQuestionsByTest($test['id']);
        }
        
        return $tests;
    }
    
    private function getQuestionsByTest($testId) {
        $sql = "SELECT * FROM questions_qcm WHERE test_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$testId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllCandidatsWithCandidatures() {
        $sql = "SELECT c.*, u.nom, u.prenom, u.email, u.telephone,
                       COUNT(ca.id) as nombre_candidatures
                FROM candidats c 
                LEFT JOIN utilisateurs u ON c.utilisateur_id = u.id 
                LEFT JOIN candidatures ca ON c.id = ca.candidat_id 
                GROUP BY c.id 
                ORDER BY c.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $candidats = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        foreach ($candidats as &$candidat) {
            $candidat['candidatures'] = $this->getCandidaturesByCandidat($candidat['id']);
        }
        
        return $candidats;
    }
    
    private function getCandidaturesByCandidat($candidatId) {
        $sql = "SELECT ca.*, p.titre as poste_titre, s.libelle as statut_libelle,
                       d.nom as departement_nom
                FROM candidatures ca 
                LEFT JOIN postes p ON ca.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN statuts_candidature s ON ca.statut_candidature_id = s.id 
                WHERE ca.candidat_id = ? 
                ORDER BY ca.date_candidature DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$candidatId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllEntretiens() {
        $sql = "SELECT e.*, c.nom as candidat_nom, c.prenom as candidat_prenom,
                       ev.nom as evaluateur_nom, ev.prenom as evaluateur_prenom,
                       p.titre as poste_titre, s.libelle as statut_libelle
                FROM entretiens e 
                LEFT JOIN candidatures ca ON e.candidature_id = ca.id 
                LEFT JOIN candidats cand ON ca.candidat_id = cand.id 
                LEFT JOIN utilisateurs c ON cand.utilisateur_id = c.id 
                LEFT JOIN evaluateurs eva ON e.evaluateur_id = eva.id 
                LEFT JOIN employes emp ON eva.employe_id = emp.id 
                LEFT JOIN utilisateurs ev ON emp.utilisateur_id = ev.id 
                LEFT JOIN postes p ON ca.poste_id = p.id 
                LEFT JOIN statuts_candidature s ON ca.statut_candidature_id = s.id 
                ORDER BY e.date_entretien DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getAllContratsEssai() {
        $sql = "SELECT ce.*, c.nom as candidat_nom, c.prenom as candidat_prenom,
                       p.titre as poste_titre, d.nom as departement_nom,
                       s.libelle as statut_libelle
                FROM contrats_essai ce 
                LEFT JOIN candidats cand ON ce.candidat_id = cand.id 
                LEFT JOIN utilisateurs c ON cand.utilisateur_id = c.id 
                LEFT JOIN postes p ON ce.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN statuts_contrat s ON ce.statut_contrat_id = s.id 
                ORDER BY ce.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getPostesEnAttenteValidation() {
        $sql = "SELECT p.*, d.nom as departement_nom, u.nom as createur_nom, u.prenom as createur_prenom
                FROM postes p 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN utilisateurs u ON p.createur_id = u.id 
                WHERE p.statut_poste_id = 1 
                ORDER BY p.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function validerPoste($posteId, $userId) {
        $sql = "UPDATE postes SET statut_poste_id = 2 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute([$posteId])) {
            $this->addPosteStatutHistorique($posteId, 2, $userId, "Validation par le DRH");
            return true;
        }
        return false;
    }
    
    public function rejeterPoste($posteId, $userId, $raison) {
        $sql = "UPDATE postes SET statut_poste_id = 3 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute([$posteId])) {
            $this->addPosteStatutHistorique($posteId, 3, $userId, "Rejeté: " . $raison);
            return true;
        }
        return false;
    }
    
    private function addPosteStatutHistorique($posteId, $statutId, $userId, $commentaire) {
        $sql = "INSERT INTO postes_statut_historique (poste_id, statut_poste_id, utilisateur_id, commentaire) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$posteId, $statutId, $userId, $commentaire]);
    }
    
    public function getRecrutementsEnAttente() {
        $sql = "SELECT ce.*, c.nom as candidat_nom, c.prenom as candidat_prenom,
                       p.titre as poste_titre, d.nom as departement_nom
                FROM contrats_essai ce 
                LEFT JOIN candidats cand ON ce.candidat_id = cand.id 
                LEFT JOIN utilisateurs c ON cand.utilisateur_id = c.id 
                LEFT JOIN postes p ON ce.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                WHERE ce.statut_contrat_id = 1 
                ORDER BY ce.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function validerRecrutement($contratId, $userId) {
        $sql = "UPDATE contrats_essai SET statut_contrat_id = 2 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute([$contratId])) {
            $this->addContratStatutHistorique($contratId, 2, $userId, "Recrutement validé par le DRH");
            return true;
        }
        return false;
    }
    
    private function addContratStatutHistorique($contratId, $statutId, $userId, $commentaire) {
        $sql = "INSERT INTO contrats_essai_statut_historique (contrat_essai_id, statut_contrat_id, utilisateur_id, commentaire) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$contratId, $statutId, $userId, $commentaire]);
    }
    
    public function getAnnoncesEnAttente() {
        $sql = "SELECT pr.*, p.titre as poste_titre, d.nom as departement_nom,
                       u.nom as createur_nom, u.prenom as createur_prenom
                FROM profils pr 
                LEFT JOIN postes p ON pr.poste_id = p.id 
                LEFT JOIN departements d ON p.departement_id = d.id 
                LEFT JOIN utilisateurs u ON pr.createur_id = u.id 
                WHERE pr.statut = 'en_attente' 
                ORDER BY pr.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function validerAnnonce($annonceId, $userId) {
        $sql = "UPDATE profils SET statut = 'valide' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$annonceId]);
    }
    
    public function signerContrat($contratId, $userId) {
        $sql = "UPDATE contrats_essai SET statut_contrat_id = 4, date_signature = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute([$contratId])) {
            $this->addContratStatutHistorique($contratId, 4, $userId, "Contrat signé par le DRH");
            return true;
        }
        return false;
    }
    
    public function getStatutsPoste() {
        $sql = "SELECT * FROM statuts_poste";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}