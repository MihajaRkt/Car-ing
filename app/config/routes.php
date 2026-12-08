<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\EntretienController;
use app\controllers\InterfaceController;
use app\controllers\VehiculeController;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

$app->map('notFound', static function () use ($app): void {
	(new SecurityHeadersMiddleware($app))->before([]);
	$app->response()->status(404);
	Flight::render('errors/error', [
		'statusCode' => 404,
		'title' => 'Page introuvable',
		'message' => "La page que vous recherchez n'existe pas ou a été déplacée.",
		'baseUrl' => defined('BASE_URL') ? BASE_URL . '/' : '/',
		'nonce' => (string) $app->get('csp_nonce'),
	]);
});

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$livreur = new InterfaceController();
	// $router->get('/', [$livreur, 'getAll']);

	$auth = new AuthController();
	$router->get('/', [$auth, 'home']);
	$router->get('/login', [$auth, 'showLogin']);
	$router->get('/register', [$auth, 'showRegister']);
	$router->post('/register', [$auth, 'postRegister']);
	$router->post('/login', [$auth, 'postLogin']);
	$router->post('/api/validate/register', [$auth, 'validateRegisterAjax']);
	$router->post('/api/validate/login', [$auth, 'validateLoginAjax']);

	$router->group('', function (Router $router) use ($auth) {
		$router->get('/logout', [$auth, 'logout']);
		$router->get('/profile', [$auth, 'profile']);
		$router->get('/profile/modifier', [$auth, 'editProfile']);
		$router->post('/profile/modifier', [$auth, 'editProfile']);
		$router->get('/profile/password', [$auth, 'changePassword']);
		$router->post('/profile/password', [$auth, 'changePassword']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/entretiens/form', [$entretien, 'form']);
		$router->post('/entretiens', [$entretien, 'create']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$v = new VehiculeController();
		$router->get('/vehicules/form', [$v, 'form']);
		$router->get('/vehicules/@id/supprimer', [$v, 'confirmDelete']);
		$router->get('/vehicules/@id/modifier', [$v, 'editForm']);
		$router->post('/vehicules/@id/modifier', [$v, 'update']);
		$router->post('/vehicules/@id/supprimer', [$v, 'delete']);
		$router->get('/vehicules/@id', [$v, 'find']);
		$router->get('/vehicules', [$v, 'liste']);
		$router->post('/vehicules', [$v, 'create']);
	}, [new RoleMiddleware(['client'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/entretiens', [$entretien, 'getAll']);
		$router->get('/entretiens/@id', [$entretien, 'find']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/gestionnaire/entretiens', [$entretien, 'getAllForManager']);
	}, [new RoleMiddleware(['gestionnaire'])]);
	
}, [SecurityHeadersMiddleware::class]);
