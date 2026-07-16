<?php

namespace app\controllers;

use app\models\PostesModel;
use Flight;

class PostesController {
    protected $postesModel;

    public function __construct() {
        $this->postesModel = new PostesModel(Flight::db());
    }

    public function listAvailable() {
        $postes = $this->postesModel->getAllAvalablePostes();
        Flight::render('postes_available_list', ['postes' => $postes]);
    }

     public function index() {
        $postes = $this->postesModel->getAllPostes();
        $departements = $this->postesModel->getDepartements();
        $statuts = $this->postesModel->getStatutsPoste();

        Flight::render('admin/postes', [
            'postes' => $postes,
            'departements' => $departements,
            'statuts' => $statuts,
            'current_page' => 'postes'
        ]);
    }

        public function index2() {
        try {
            // Fetch all posts with department and status information
            $postes = $this->postesModel->getAllPostes();
            
            // Render the view
            Flight::render('candidatures', [
                'postes' => $postes,
                'current_page' => 'postes'
            ]);
            
        } catch (\Exception $e) {
            Flight::error($e);
        }
    }

    public function create() {
        $titre = Flight::request()->data->titre;
        $description = Flight::request()->data->description;
        $departement_id = Flight::request()->data->departement_id;
        $salaire_min = Flight::request()->data->salaire_min;
        $salaire_max = Flight::request()->data->salaire_max;
        $statut_poste_id = Flight::request()->data->statut_poste_id;
        $date_expiration = Flight::request()->data->date_expiration ?: null;

        if (empty($titre) || empty($departement_id) || empty($statut_poste_id)) {
            Flight::json(['success' => false, 'message' => 'Le titre, le département et le statut sont requis.'], 400);
            return;
        }

        if ($this->postesModel->createPoste($titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration)) {
            Flight::json(['success' => true, 'message' => 'Poste créé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la création du poste.'], 500);
        }
    }

    public function update($id) {
        $titre = Flight::request()->data->titre;
        $description = Flight::request()->data->description;
        $departement_id = Flight::request()->data->departement_id;
        $salaire_min = Flight::request()->data->salaire_min;
        $salaire_max = Flight::request()->data->salaire_max;
        $statut_poste_id = Flight::request()->data->statut_poste_id;
        $date_expiration = Flight::request()->data->date_expiration ?: null;

        if (empty($titre) || empty($departement_id) || empty($statut_poste_id)) {
            Flight::json(['success' => false, 'message' => 'Le titre, le département et le statut sont requis.'], 400);
            return;
        }

        if ($this->postesModel->updatePoste($id, $titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration)) {
            Flight::json(['success' => true, 'message' => 'Poste modifié avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la modification du poste.'], 500);
        }
    }

    public function delete($id) {
        if ($this->postesModel->deletePoste($id)) {
            Flight::json(['success' => true, 'message' => 'Poste supprimé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la suppression du poste.'], 500);
        }
    }
}