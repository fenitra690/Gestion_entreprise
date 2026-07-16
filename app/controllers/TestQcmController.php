<?php

namespace app\controllers;

use app\models\TestQcmModel;
use app\models\PostesModel;
use app\models\ProfilModel;

use Flight;

class TestQcmController {
    private $model;
    protected $postesModel;
    protected $profilModel;

    public function __construct() {
        $this->model = new TestQcmModel(Flight::db());
        $this->postesModel= new PostesModel(Flight::db());
        $this->profilModel= new ProfilModel(Flight::db());

    }

    public function insertForm() {
        $profils=$this->profilModel->getAll();
        $tests=$this->model->getAll();
        $current_page = 'tests';
        Flight::render('Qcm_tests_insert',['profils' => $profils,'tests' => $tests, 'current_page' => $current_page]);
    }

    public function insert() {
        $titre = $_POST['titre'];
        $poste_id = $_POST['profil_id'];
        $description = $_POST['description'];
        $this->model->insert($titre, $poste_id, $description);
            header('Location: /admin/tests');
    exit();
    }

    public function list() {
        $tests = $this->model->getAll();
        Flight::render('test_qcm_list', ['tests' => $tests]);
    }

    public function insertQuestionForm() {
    $tests = $this->model->getAll(); // Get all tests for selection
    $test_selected = $this->model->getById($_GET['id']) ?? null; 
    $questions = $this->model->getAllQuestionsByTestId($_GET['id']) ?? null;
    $current_page = 'tests';
    Flight::render('Qcm_question_insert', ['tests' => $tests, 'test_selected' => $test_selected,
    'questions' => $questions, 'current_page' => $current_page]);
}

public function insertQuestion() {
    $test_id = $_POST['test_id'];
    $enonce = $_POST['enonce'];
    $reponses_possibles = $_POST['reponses_possibles'];
    $reponse_valide = $_POST['reponse_valide'];
    $this->model->insertQuestion($test_id, $enonce, $reponses_possibles, $reponse_valide);
    header('Location: /questions_qcm/insert?id=' . $test_id);
    exit();
}
public function takeTest() {
    // Récupérer les données du formulaire
    $candidature_id = $_POST['candidature_id']; // Changé de candidature_id à candidat_id
    $candidat_id =$this->postesModel->getCandidatIdByCandidatureId($candidature_id);
    $test_id = $_POST['test_id'];
    $date_passage = date('Y-m-d H:i:s');
    $score = 0;
    
    // Insérer le passage du test
    $this->model->insertQcmTestPassages($candidat_id, $test_id, $date_passage, $score);
    
    // Récupérer l'ID du passage nouvellement créé
    $passage_id = $this->model->getLastInsertId();
    
    // Récupérer toutes les questions du test
    $questions = $this->model->getAllQuestionsByTestId($test_id);
    
    $total_score = 0;
    
    foreach ($questions as $question) {
        $question_id = $question['id'];
        $response_donnee = $_POST['reponse_' . $question_id] ?? null;
        
        // Vérifier si la réponse est correcte
        $est_correct = ($response_donnee == $question['reponse_valide']) ? 1 : 0;
        
        // Ajouter au score si correct
        if ($est_correct) {
            $total_score += $question['point'];
        }
        
        // Insérer la réponse du candidat
        $this->model->insertResponseQcmCandidats(
            $candidat_id, 
            $question_id, 
            $passage_id, 
            $response_donnee, 
            $est_correct
        );
    }
    
    // Mettre à jour le score final
    $this->model->updateTestScore($passage_id, $total_score);
    
    Flight::render('success_candidature');
}

public function TestForm() {
    $test_id = $_GET['id'] ?? null;
    $candidature_id = $_GET['candidature_id'] ?? null;
    
    
    if (!$test_id || !$candidature_id) {
        Flight::json(['Error' => false, 'message' => 'Paramètres manquants'], 400);
        if (!$test_id) {
            error_log("Test ID manquant");
        }
        if (!$candidature_id) {
            error_log("Candidature ID manquant");
        }
        return;
    }

    $test_selected = $this->model->getById($test_id) ?? null;
    $questions = $this->model->getAllQuestionsByTestId($test_id);

    Flight::render('Take_test', [
        'questions' => $questions,
        'test_selected' => $test_selected,
        'candidature_id' => $candidature_id
    ]);
}





}