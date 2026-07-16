<?php
namespace App\Controllers;

use Flight;
use app\models\AdminModel;

class EvaluateurController {
    protected $adminModel;
    protected $evaluateurId;
    
    public function __construct() {
        // Récupérer l'instance de la base de données depuis Flight
        $db = Flight::db();
        $this->adminModel = new AdminModel($db);
        
        // Récupérer l'ID de l'évaluateur connecté (à adapter selon votre système d'authentification)
        $this->evaluateurId = $this->getEvaluateurId();
    }
    
    public function dashboard() {
        try {
            // Récupérer les données spécifiques à l'évaluateur
            $data = [
                'total_annonces' => $this->getAnnoncesEvaluateur(),
                'total_tests' => $this->getTestsEvaluateur(),
                'total_candidats' => $this->getCandidatsEvaluateur(),
                'total_entretiens' => $this->getTotalEntretiensEvaluateur(),
                'evaluations_attente' => $this->getEvaluationsEnAttente(),
                'candidatures_recentes' => $this->getCandidaturesRecentes(),
                'entretiens_evaluateur' => $this->getEntretiensEvaluateur(),
                'current_page' => 'dashboard'
            ];
            
            // Afficher la vue du dashboard évaluateur
            Flight::render('evaluateur/dashboard', $data);
            
        } catch (\Exception $e) {
            Flight::json(['error' => 'Erreur lors du chargement du dashboard: ' . $e->getMessage()], 500);
        }
    }
    
    private function getEvaluateurId() {
        // À adapter selon votre système d'authentification
        // Exemple : récupérer depuis la session
        if (isset($_SESSION['user_id'])) {
            return $_SESSION['user_id'];
        }
        
        // Pour les tests, retourner un ID par défaut
        return 1;
    }
    
    private function getAnnoncesEvaluateur() {
        $sql = "SELECT COUNT(DISTINCT p.id) as count 
                FROM profils p
                INNER JOIN postes po ON p.poste_id = po.id
                INNER JOIN candidatures c ON c.poste_id= po.id
                INNER JOIN entretiens e ON e.candidature_id = c.id
                WHERE e.evaluateur_id = ?";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getTestsEvaluateur() {
        $sql = "SELECT COUNT(DISTINCT t.id) as count 
                FROM tests_qcm t
                INNER JOIN profils p ON t.profil_id = p.id
                INNER JOIN candidatures c ON c.poste_id = p.poste_id
                INNER JOIN entretiens e ON e.candidature_id = c.id
                WHERE e.evaluateur_id = ?";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getCandidatsEvaluateur() {
        $sql = "SELECT COUNT(DISTINCT c.id) as count 
                FROM candidats c
                INNER JOIN candidatures ca ON c.id = ca.candidat_id
                INNER JOIN entretiens e ON ca.id = e.candidature_id
                WHERE e.evaluateur_id = ?";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getTotalEntretiensEvaluateur() {
        $sql = "SELECT COUNT(*) as count FROM entretiens WHERE evaluateur_id = ?";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getEvaluationsEnAttente() {
        $sql = "SELECT COUNT(*) as count 
                FROM entretiens 
                WHERE evaluateur_id = ? 
                AND date_entretien > NOW() 
                AND note = 0";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getCandidaturesRecentes() {
        $sql = "SELECT ca.*, u.nom as candidat_nom, u.prenom as candidat_prenom, 
                       po.titre as annonce_titre, sc.libelle as statut_libelle
                FROM candidatures ca
                INNER JOIN candidats cand ON ca.candidat_id = cand.id
                INNER JOIN utilisateurs u ON cand.utilisateur_id = u.id
                INNER JOIN postes po ON ca.poste_id = po.id
                INNER JOIN profils p ON po.id = p.poste_id
                INNER JOIN statuts_candidature sc ON ca.statut_candidature_id = sc.id
                INNER JOIN entretiens e ON ca.id = e.candidature_id
                WHERE e.evaluateur_id = ?
                ORDER BY ca.date_candidature DESC
                LIMIT 10";
        
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getEntretiensEvaluateur() {
        $sql = "SELECT e.*, u.nom as candidat_nom, u.prenom as candidat_prenom,
                       po.titre as annonce_titre, sc.libelle as statut_libelle,
                       cand.id as candidat_id
                FROM entretiens e
                INNER JOIN candidatures ca ON e.candidature_id = ca.id
                INNER JOIN candidats c ON ca.candidat_id = c.id
                INNER JOIN utilisateurs u ON c.utilisateur_id = u.id
                INNER JOIN postes po ON ca.poste_id = po.id
                INNER JOIN profils p ON po.id = p.poste_id
                INNER JOIN statuts_candidature sc ON ca.statut_candidature_id = sc.id
                INNER JOIN candidats cand ON c.id = cand.id
                WHERE e.evaluateur_id = ?
                ORDER BY e.date_entretien DESC
                LIMIT 10";
        
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute([$this->evaluateurId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}