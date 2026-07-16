<?php

namespace app\controllers;

use app\models\ScoringModel;
use Flight;

class ScoringController
{

    // Liste des tests 
    public function index()
    {
        $model = new ScoringModel(Flight::db());
        $tests = $model->getAllTests();
            
        Flight::render('tests', ['tests' => $tests, 'current_page' => 'dashboard']);
    }

    public function candidats($id)
    {
        $req = Flight::request()->query;

        // Qualifié
        $qualifie = $req['qualifie'] ?? null;
        if ($qualifie === "true")
            $qualifie = true;
        elseif ($qualifie === "false")
            $qualifie = false;
        else
            $qualifie = null;

        // Diplôme
        $diplome = $req['diplome'] ?? null;
        // Expérience
        $experience = $req['minexp'] ?? null;
        // Compétences
        $competences = $req['competences'] ?? null;
        if ($competences)
            $competences = explode(',', $competences);

        $model = new ScoringModel(Flight::db());
        $diplomes_list = $model->getAllDiplomes();
        $competences_list = $model->getAllCompetences();
        $candidats = $model->getCandidatsByTest(
            $id,
            $qualifie,
            $diplome,
            $experience,
            $competences
        );

        Flight::render('candidats', [
            'candidats' => $candidats,
            'test_id' => $id,
            'diplomes_list' => $diplomes_list,
            'competences_list' => $competences_list,
            'current_qualifie' => $qualifie,
            'current_diplome' => $diplome,
            'current_experience' => $experience,
            'current_competences' => $competences
        ]);
    }

    // Profil complet candidat
    public function profil($id)
    {
        $model = new ScoringModel(Flight::db());
        $profil = $model->getProfil($id);
        Flight::render('profil', ['profil' => $profil]);
    }

    public function showEvaluation($candidatureId)
    {
        $model = new ScoringModel(Flight::db());
        $evaluateurId = 1; // à remplacer par l’utilisateur connecté
        $tags = $model->getAllTags();

        // Récupérer toutes les candidatures avec infos candidat + poste
        $candidatures = $model->getAllCandidaturesWithInfo();

        Flight::render("evaluation", [
            "candidature_id" => $candidatureId,
            "evaluateur_id" => $evaluateurId,
            "tags" => $tags,
            "candidatures" => $candidatures,
            "current_page" => 'dwdw'
        ]);
    }


    // Enregistre l'évaluation
    public function saveEvaluation()
    {
        $model = new ScoringModel(Flight::db());
        $candidature = Flight::request()->data["candidature_id"];
        $evaluateur = Flight::request()->data["evaluateur_id"];
        $points = Flight::request()->data["points"];   // tableau []
        $commentaire = Flight::request()->data["commentaire"];
        $tag = Flight::request()->data["tag"];

        $model->setNoteEntretien($points, $candidature, $evaluateur, $tag, $commentaire);

        Flight::redirect("/candidatures/$candidature/evaluation?success=1");
    }

    public function validateQCM($testId)
    {
        $model = new ScoringModel(Flight::db());

        header('Content-Type: application/json'); // Toujours renvoyer JSON

        if (!$testId) {
            echo json_encode([
                'success' => false,
                'message' => 'ID du test manquant.'
            ]);
            return;
        }

        try {
            $ok = $model->validateTestQCM($testId); // Retourne true si succès

            echo json_encode([
                'success' => $ok,
                'message' => $ok
                    ? "Tous les emails ont été envoyés avec succès et les dates d’entretien communiquées aux candidats retenus."
                    : "Le test n'a pas été validé pour certains candidats."
            ]);
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function validate($test)
    {
        Flight::render("validate_test", ["testId" => $test]);
    }
    public function calendar()
    {
        $model = new ScoringModel(Flight::db());
        $entretiens = $model->getEntretien();
        $current_page = 'entretiens';
        Flight::render('calendrier', ['entretiens' => $entretiens , 'current_page' => $current_page]);
    }

    public function getEntretienByDate($date)
    {
        $model = new ScoringModel(Flight::db());
        $postes = $model->getEntretienByDate($date);
        Flight::render('entretien_postes', ['postes' => $postes, 'current_page' =>'entretien']);
    }

    public function getEntretiensByPoste($poste)
    {
        $model = new ScoringModel(Flight::db());
        $candidats = $model->getEntretiensByPoste($poste);
        Flight::render('entretien_candidats', ['candidats' => $candidats, 'poste_id' => $poste, 'current_page' =>'entretien']);
    }

    public function getInfoCandidature($candidature, $poste) {
        $model = new ScoringModel(Flight::db());
        $infos = $model->getInfoByCandidature($candidature, $poste);
        header('Content-Type: application/json');
        echo json_encode($infos);
        exit;

    }

}
