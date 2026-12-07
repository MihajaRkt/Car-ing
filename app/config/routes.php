<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\EntretienController;
use app\controllers\InterfaceController;

use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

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

	$router->group('', function (Router $router) use ($auth) {
		$router->get('/logout', [$auth, 'logout']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/entretiens/form', [$entretien, 'form']);
		$router->post('/entretiens', [$entretien, 'create']);
	}, [new RoleMiddleware(['gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/entretiens', [$entretien, 'getAll']);
		$router->get('/entretiens/@id', [$entretien, 'find']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);
	
}, [SecurityHeadersMiddleware::class]);
