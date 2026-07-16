<?php 

namespace app\controllers;

use Flight;
use app\models\PosteModel;

class PosteController {
    protected $posteModel;

    public function _construct() {
        $this->$posteModel = new PosteModel(Flight::db());
    }

    public function showListPoste() {
        $postes = $posteModel->getAllPostes();
        Flight::render('annonce_list',['postes'=> $postes]);
    }
}

?>