<?php
namespace app\controllers;

use Flight;
use app\models\UserModel;

class AuthController {
    protected $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel(Flight::db());
    }

    public function showProfileSelection() {
        Flight::render('profile_selection');
    }
    
    public function showLogin() {
        $type_utilisateur = Flight::request()->query->type_utilisateur;
        
        if (!$type_utilisateur) {
            Flight::redirect('/login');
            return;
        }
        
        Flight::render('login', ['type_utilisateur' => $type_utilisateur]);
    }
    
    public function showRegister() {
        Flight::render('register');
    }
    
    public function register() {
        $nom = Flight::request()->data->nom;
        $prenom = Flight::request()->data->prenom;
        $email = Flight::request()->data->email;
        $password = Flight::request()->data->password;
        $confirm_password = Flight::request()->data->confirm_password;
        $genre_id = Flight::request()->data->genre_id;
        $telephone = Flight::request()->data->telephone;
        $type_utilisateur_id = Flight::request()->data->type_utilisateur_id ?? 4; // Par défaut candidat
        
        if ($password !== $confirm_password) {
            Flight::json(['success' => false, 'message' => 'Les mots de passe ne correspondent pas.'], 400);
            return;
        }
        
        if ($this->userModel->getUserByEmail($email)) {
            Flight::json(['success' => false, 'message' => 'Cet email est déjà utilisé.'], 400);
            return;
        }
        
        if ($this->userModel->createUser($nom, $prenom, $email, $password, $genre_id, $telephone, $type_utilisateur_id)) {
            Flight::json(['success' => true, 'message' => 'Inscription réussie. Vous pouvez maintenant vous connecter.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de l\'inscription.'], 500);
        }
    }
    
    public function login() {
        $email = Flight::request()->data->email;
        $password = Flight::request()->data->password;
        $type_utilisateur_id = Flight::request()->data->type_utilisateur;
    
        // ⚠️ Mode test : on désactive la vérification du user
        // $user = $this->userModel->verifyUser($email, $password);
    
        // Faux utilisateur pour tests
        $user = [
            'id' => 1,
            'email' => $email,
            'nom' => 'Test',
            'prenom' => 'User',
            'type_utilisateur_id' => $type_utilisateur_id,
        ];
    
        // Vérifier que le type d'utilisateur correspond
        if ($user['type_utilisateur_id'] != $type_utilisateur_id) {
            Flight::json(['success' => false, 'message' => 'Ce compte n\'a pas les droits d\'accès pour le profil sélectionné.'], 401);
            return;
        }
    
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_type'] = $user['type_utilisateur_id'];
    
        // Redirection vers le dashboard approprié
        $redirectUrl = $this->getDashboardUrl($user['type_utilisateur_id']);
    
        Flight::json(['success' => true, 'message' => 'Connexion réussie.', 'redirect' => $redirectUrl]);
    }
    
    
    private function getDashboardUrl($type_utilisateur_id) {
        switch ($type_utilisateur_id) {
            case 1: // Administrateur
                return '/admin/dashboard';
            case 2: // Employé (Recruteur)
                return '/recruteur/dashboard';
            case 3: // RH
                return '/evaluateur/dashboard';
            case 4: // Candidat
                return '/candidat/dashboard';
            default:
                return '/dashboard';
        }
    }
    
    public function logout() {
        session_start();
        session_destroy();
        Flight::redirect('/');
    }
}