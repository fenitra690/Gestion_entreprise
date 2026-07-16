<?php
namespace app\controllers;

use Flight;
use app\models\DepartementModel;

class DepartementController {
    protected $departementModel;
    
    public function __construct() {
        $this->departementModel = new DepartementModel(Flight::db());

    }
    
    public function index() {
        $departements = $this->departementModel->getAllDepartements();
        $responsables = $this->departementModel->getResponsables();
        
        Flight::render('admin/departements', [
            'departements' => $departements,
            'responsables' => $responsables,
            'current_page' => 'departements'
        ]);
    }
    
    public function create() {
        $nom = Flight::request()->data->nom;
        $description = Flight::request()->data->description;
        $responsable_id = Flight::request()->data->responsable_id ?: null;
        
        if (empty($nom)) {
            Flight::json(['success' => false, 'message' => 'Le nom du département est requis.'], 400);
            return;
        }
        
        if ($this->departementModel->createDepartement($nom, $description, $responsable_id)) {
            Flight::json(['success' => true, 'message' => 'Département créé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la création du département.'], 500);
        }
    }
    
    public function update($id) {
        $nom = Flight::request()->data->nom;
        $description = Flight::request()->data->description;
        $responsable_id = Flight::request()->data->responsable_id ?: null;
        
        if (empty($nom)) {
            Flight::json(['success' => false, 'message' => 'Le nom du département est requis.'], 400);
            return;
        }
        
        if ($this->departementModel->updateDepartement($id, $nom, $description, $responsable_id)) {
            Flight::json(['success' => true, 'message' => 'Département modifié avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la modification du département.'], 500);
        }
    }
    
    public function delete($id) {
        if ($this->departementModel->deleteDepartement($id)) {
            Flight::json(['success' => true, 'message' => 'Département supprimé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la suppression du département.'], 500);
        }
    }
}