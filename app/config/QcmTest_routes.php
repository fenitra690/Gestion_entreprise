<?php

use app\controllers\TestQcmController;
use app\controllers\PostesController;

$TestQcmController = new TestQcmController();
$PostesController = new PostesController();
 
$router->get('/admin/tests', [$TestQcmController, 'insertForm']);
$router->post('/tests_qcm/insert', [$TestQcmController, 'insert']);

$router->get('/questions_qcm/insert', [$TestQcmController, 'insertQuestionForm']);
$router->post('/questions_qcm/insert', [$TestQcmController, 'insertQuestion']);

$router->get('/questions_qcm/take', [$TestQcmController, 'TestForm']);
$router->post('/take_test/submit', [$TestQcmController, 'takeTest']);


$router->get('/postes/available', [$PostesController, 'listAvailable']);
?>