<?php
namespace app\controllers;

use Flight;
use app\models\AdminModel;
use app\models\DashboardModel;

class AdminController {
    protected $adminModel; 
    
    public function __construct() {
        $this->adminModel = new AdminModel(Flight::db());
    }

    public function getDashboardData() {
        $dashboardModel = new DashboardModel(Flight::db());
        
        return [
            'kpis' => $dashboardModel->getKPIPrincipaux(),
            'evolution_candidatures' => $dashboardModel->getCandidaturesEvolution('2024-01-01', '2024-12-31'),
            'repartition_statuts' => $dashboardModel->getCandidaturesParStatut(),
            'postes_demandes' => $dashboardModel->getPostesPlusDemandes(),
            'repartition_genre' => $dashboardModel->getRepartitionParGenre(),
            'scores_tests' => $dashboardModel->getScoresMoyensTests()
        ];
    }
    
    public function dashboard() {
        $stats = $this->adminModel->getDashboardStats();
        $stats2 = $this->getDashboardData();        
        Flight::render('admin/dashboard', [
            'stats' => $stats,
            'stats2' => $stats2,
            'current_page' => 'dashboard'
        ]);
    }
    
    public function departements() {
        $departements = $this->adminModel->getAllDepartements();
        
        Flight::render('admin/departements', [
            'departements' => $departements,
            'current_page' => 'departements'
        ]);
    }
    
    public function postes() {
        $postes = $this->adminModel->getAllPostes();
        $statuts = $this->adminModel->getStatutsPoste();
        
        Flight::render('admin/postes', [
            'postes' => $postes,
            'statuts' => $statuts,
            'current_page' => 'postes'
        ]);
    }
    
    public function employes() {
        $employes = $this->adminModel->getAllEmployes();
        
        Flight::render('admin/employes', [
            'employes' => $employes,
            'current_page' => 'employes'
        ]);
    }
    
    public function annonces() {
        $annonces = $this->adminModel->getAllAnnonces();
        
        Flight::render('admin/annonces', [
            'annonces' => $annonces,
            'current_page' => 'annonces'
        ]);
    }
    
    public function tests() {
        $tests = $this->adminModel->getAllTestsWithQuestions();
        
        Flight::render('admin/tests', [
            'tests' => $tests,
            'current_page' => 'tests'
        ]);
    }
    
    public function candidats() {
        $candidats = $this->adminModel->getAllCandidatsWithCandidatures();
        
        Flight::render('admin/candidats', [
            'candidats' => $candidats,
            'current_page' => 'candidats'
        ]);
    }
    
    public function entretiens() {
        $entretiens = $this->adminModel->getAllEntretiens();
        
        Flight::render('admin/entretiens', [
            'entretiens' => $entretiens,
            'current_page' => 'entretiens'
        ]);
    }
    
    public function contrats() {
        $contrats = $this->adminModel->getAllContratsEssai();
        
        Flight::render('admin/contrats', [
            'contrats' => $contrats,
            'current_page' => 'contrats'
        ]);
    }
    
    public function validationPoste() {
        $postesEnAttente = $this->adminModel->getPostesEnAttenteValidation();
        
        Flight::render('admin/validation_poste', [
            'postes' => $postesEnAttente,
            'current_page' => 'validation'
        ]);
    }
    
    public function validerPoste($id) {
        if ($this->adminModel->validerPoste($id, $_SESSION['user_id'])) {
            Flight::json(['success' => true, 'message' => 'Poste validé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la validation.'], 500);
        }
    }
    
    public function rejeterPoste($id) {
        $raison = Flight::request()->data->raison;
        if ($this->adminModel->rejeterPoste($id, $_SESSION['user_id'], $raison)) {
            Flight::json(['success' => true, 'message' => 'Poste rejeté avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors du rejet.'], 500);
        }
    }
    
    public function validationRecrutement() {
        $recrutementsEnAttente = $this->adminModel->getRecrutementsEnAttente();
        
        Flight::render('admin/validation_recrutement', [
            'recrutements' => $recrutementsEnAttente,
            'current_page' => 'validation'
        ]);
    }
    
    public function validerRecrutement($id) {
        if ($this->adminModel->validerRecrutement($id, $_SESSION['user_id'])) {
            Flight::json(['success' => true, 'message' => 'Recrutement validé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la validation.'], 500);
        }
    }
    
    public function validationAnnonce() {
        $annoncesEnAttente = $this->adminModel->getAnnoncesEnAttente();
        
        Flight::render('admin/validation_annonce', [
            'annonces' => $annoncesEnAttente,
            'current_page' => 'validation'
        ]);
    }
    
    public function validerAnnonce($id) {
        if ($this->adminModel->validerAnnonce($id, $_SESSION['user_id'])) {
            Flight::json(['success' => true, 'message' => 'Annonce validée avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la validation.'], 500);
        }
    }
    
    public function signatureContrat($id) {
        if ($this->adminModel->signerContrat($id, $_SESSION['user_id'])) {
            Flight::json(['success' => true, 'message' => 'Contrat signé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la signature.'], 500);
        }
    }
}