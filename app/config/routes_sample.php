<?php
use app\controllers\AuthController;
use app\controllers\ProfilController;
use app\controllers\CandidatController;
use flight\Engine;
use flight\net\Router;
// use Flight; 
use app\controllers\ScoringController;
use app\controllers\FinalProfilsController;
use app\controllers\AdminController;
use app\models\ScoringModel;

/** 
 * @var Router $router 
 * @var Engine $app
 */
/*$router->get('/', function() use ($app) {
	$Welcome_Controller = new WelcomeController($app);
	$app->render('welcome', [ 'message' => 'It works!!' ]);
});*/


$authController = new AuthController();
$router->get('/', [ $authController, 'showProfileSelection' ]); 

// Routes d'authentification
$router->get('/login', [$authController, 'showLogin']);
$router->get('/register', [$authController, 'showRegister']);
$router->post('/register', [$authController, 'register']);
$router->post('/login', [$authController, 'login']);
$router->get('/logout', [$authController, 'logout']);


// $adminController = new AdminController();
// $router->get('/admin/dashboard', [$adminController, 'dashboard']);


