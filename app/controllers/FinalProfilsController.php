<?php

namespace app\controllers;

use app\models\ScoringModel; 
use Flight;

class FinalProfilsController 
{

    // Affichage des profils qualifiés avec filtres
    public function index() 
    {
        $model = new ScoringModel(Flight::db());
        $profilId = $_GET['profil'] ?? null;  
        $filters = [
            'nom' => $_GET['nom'] ?? null,
            'email' => $_GET['email'] ?? null,
            'note_min' => $_GET['note_min'] ?? null,
        ];

        $annonces = $model->getAllProfils(); 

        $profils = [];
        if ($profilId) {
            $profils = $model->getFinalProfilsFiltered($profilId, $filters);
        }

        Flight::render('final_profils', ['content' => 'Profils qualifies apres entretiens','profils'=> $profils, 'annonces' => $annonces, 'selected_profil' => $profilId, 'current_page' => 'validation']);

    }

    public function json()
    {
        $model = new ScoringModel(Flight::db());
        $profilId = $_GET['profil'] ?? null; 
        $filters = [
            'nom' => $_GET['nom'] ?? null,
            'email' => $_GET['email'] ?? null,
            'note_min' => $_GET['note_min'] ?? null,
        ];

        $profils = [];
        if ($profilId) {
            $profils = $model->getFinalProfilsFiltered($profilId, $filters);
        }
            // Debug : voir la structure des données
    // error_log(print_r($profils, true));
    
    Flight::json($profils);
    }
}
