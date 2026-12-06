<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\LivreurController;
use app\controllers\TrajetController;
use app\controllers\VehiculeController;
use app\controllers\LivraisonController;
use app\controllers\StatueController;
use app\controllers\InterfaceController;

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\models\ProductModel;
use app\controllers\WelcomeController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$livreur = new InterfaceController();
	// $router->get('/', [$livreur, 'getAll']);

	$auth = new AuthController();
	$router->get('/', [$auth, 'showLogin']);
	$router->get('/register', [$auth, 'showRegister']);
	$router->post('/register', [$auth, 'postRegister']);
	$router->post('/login', [$auth, 'postLogin']);
	$router->post('/api/validate/register', [$auth, 'validateRegisterAjax']);
	$router->post('/api/validate/login', [$auth, 'validateLoginAjax']);
}, [SecurityHeadersMiddleware::class]);
