<?php


namespace app\controllers;

use Flight;
use app\models\UserModel;



class UserController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel(Flight::db());
    }
    
    public function listUsers() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
            return;
        }
        
        $users = $this->userModel->getAllUsersWithDetails();
        Flight::render('users/list', ['users' => $users]);
    }
}