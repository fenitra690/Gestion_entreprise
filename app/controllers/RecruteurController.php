<?php
namespace App\Controllers;

use Flight;
use app\models\AdminModel;
use app\models\EmployeModel;

class RecruteurController { 
    protected $adminModel;
    protected $employeModel;
    protected $db;

    
    public function __construct() {
        $this->db = Flight::db();

        // Récupérer l'instance de la base de données depuis Flight
        $db = Flight::db();
        $this->adminModel = new AdminModel($db);
        $this->employeModel = new EmployeModel($db);
    }

    public function employes() {
        $employes = $this->employeModel->getAllEmployes();
        $departements = $this->employeModel->getDepartements();
        $genres = $this->employeModel->getGenres();
        $typesUtilisateurs = $this->employeModel->getTypesUtilisateurs();
        
        Flight::render('recruteur/employes', [
            'employes' => $employes,
            'departements' => $departements,
            'genres' => $genres,
            'typesUtilisateurs' => $typesUtilisateurs,
            'current_page' => 'employes'
        ]);
    }

    public function annonces() {
        // Récupérer tous les profils avec tri par urgence
        $stmt = $this->db->prepare("
            SELECT p.*, po.titre as poste_titre, d.nom as departement_nom,
                   nu.libelle as urgence_libelle, td.libelle as diplome_libelle,
                   f.libelle as filiere_libelle
            FROM profils p
            LEFT JOIN postes po ON p.poste_id = po.id
            LEFT JOIN departements d ON po.departement_id = d.id
            LEFT JOIN niveau_urgences nu ON p.niveau_urgence_id = nu.id
            LEFT JOIN types_diplomes td ON p.type_diplome_id = td.id
            LEFT JOIN filieres f ON p.filiere_id = f.id
            ORDER BY nu.id ASC, p.date_limite ASC
        "); 
        $stmt->execute();
        $profils = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Récupérer les niveaux d'urgence pour le filtre
        $stmt = $this->db->prepare("SELECT * FROM niveau_urgences ORDER BY id ASC");
        $stmt->execute();
        $niveauUrgences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        Flight::render('recruteur/annonces', [
            'profils' => $profils,
            'niveauUrgences' => $niveauUrgences,
            'current_page' => 'annonces'
        ]);
    }
    
    public function dashboard() {
        try {
            // Récupérer les statistiques du dashboard
            $stats = $this->adminModel->getDashboardStats();
            
            // Récupérer les données supplémentaires spécifiques au recruteur
            $additionalData = [
                'total_annonces' => $this->getCount('profils'),
                'total_tests' => $this->getCount('tests_qcm'),
                'candidatures_recentes' => $this->getCandidaturesRecentes(),
                'entretiens_evaluateur' => $this->getEntretiensParEvaluateur()
            ];
            
            // Fusionner toutes les données
            $data = array_merge($stats, $additionalData);
            
            // Afficher la vue du dashboard recruteur
            Flight::render('recruteur/dashboard', $data);
            
        } catch (\Exception $e) {
            Flight::json(['error' => 'Erreur lors du chargement du dashboard: ' . $e->getMessage()], 500);
        }
    }
    
    private function getCount($table) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
    }
    
    private function getCandidaturesRecentes() {
        $sql = "SELECT ca.*, u.nom as candidat_nom, u.prenom as candidat_prenom, 
                       po.titre as annonce_titre, sc.libelle as statut_libelle
                FROM candidatures ca
                LEFT JOIN candidats cand ON ca.candidat_id = cand.id
                LEFT JOIN utilisateurs u ON cand.utilisateur_id = u.id
                LEFT JOIN postes po ON ca.poste_id = po.id
                LEFT JOIN profils p ON po.id = p.poste_id
                LEFT JOIN statuts_candidature sc ON ca.statut_candidature_id = sc.id
                ORDER BY ca.date_candidature DESC
                LIMIT 10";
        
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    private function getEntretiensParEvaluateur() {
        $sql = "SELECT e.*, eva.nom as evaluateur_nom, eva.prenom as evaluateur_prenom,
                       cand.nom as candidat_nom, cand.prenom as candidat_prenom,
                       po.titre as annonce_titre, sc.libelle as statut_libelle
                FROM entretiens e
                LEFT JOIN evaluateurs ev ON e.evaluateur_id = ev.id
                LEFT JOIN employes emp ON ev.employe_id = emp.id
                LEFT JOIN utilisateurs eva ON emp.utilisateur_id = eva.id
                LEFT JOIN candidatures ca ON e.candidature_id = ca.id
                LEFT JOIN candidats c ON ca.candidat_id = c.id
                LEFT JOIN utilisateurs cand ON c.utilisateur_id = cand.id
                LEFT JOIN postes po ON ca.poste_id = po.id
                LEFT JOIN profils p ON po.id = p.poste_id
                LEFT JOIN statuts_candidature sc ON ca.statut_candidature_id = sc.id
                ORDER BY e.date_entretien DESC
                LIMIT 10";
        
        $stmt = $this->adminModel->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}