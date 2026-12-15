<?php

use app\controllers\AdminController;
use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\EntretienController;
use app\controllers\InterfaceController;
use app\controllers\TypeEntretienController;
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
		'title' => t('page_introuvable'),
		'message' => t('page_introuvable_message'),
		'baseUrl' => defined('BASE_URL') ? BASE_URL . '/' : '/',
		'nonce' => (string) $app->get('csp_nonce'),
	]);
});

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$livreur = new InterfaceController();

	$auth = new AuthController();
	$router->get('/', [$auth, 'home']);
	$router->get('/login', [$auth, 'showLogin']);
	$router->post('/login', [$auth, 'postLogin']);
	$router->get('/mdp-forgot', [$auth, 'formOubliPassword']);
	$router->get('/password-reset/request', [$auth, 'requestPasswordReset']);
	$router->post('/password-reset/request', [$auth, 'requestPasswordReset']);
	$router->get('/auth/reset-password', [$auth, 'showResetPasswordForm']);
	$router->post('/auth/reset-password', [$auth, 'processResetPassword']);
	$router->get('/register', [$auth, 'showRegister']);
	$router->post('/register', [$auth, 'postRegister']);
	$router->get('/auth/verify-email', [$auth, 'verifyEmail']);
	$router->post('/auth/verify-email/resend', [$auth, 'resendVerificationEmail']);
	$router->get('/auth/verify-email-change', [$auth, 'verifyEmailChange']);
	$router->post('/api/validate/register', [$auth, 'validateRegisterAjax']);
	$router->post('/api/validate/login', [$auth, 'validateLoginAjax']);
	$router->post('/reinitialize', [$auth, 'reinitialiser']);

	// Changement de langue : accessible aussi aux visiteurs non connectés
	// (la préférence est alors conservée en session).
	$router->post('/profile/language', [$auth, 'changeLanguage']);

	$router->group('', function (Router $router) use ($auth) {
		$router->get('/logout', [$auth, 'logout']);
		$router->get('/profile', [$auth, 'profile']);
		$router->get('/profile/modifier', [$auth, 'editProfile']);
		$router->post('/profile/modifier', [$auth, 'editProfile']);
		$router->get('/profile/password', [$auth, 'changePassword']);
		$router->post('/profile/password', [$auth, 'changePassword']);
		$router->get('/profile/email', [$auth, 'changeEmail']);
		$router->post('/profile/email', [$auth, 'changeEmail']);
		$router->post('/profile/email/cancel', [$auth, 'cancelEmailChange']);
		$router->post('/profile/email/resend', [$auth, 'resendEmailChange']);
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
		$router->get('/entretiensAdmin/@id', [$entretien, 'findWithoutUser']);
		$router->get('/services', [$entretien, 'services']);
	}, [new RoleMiddleware(['client', 'gestionnaire', 'admin'])]);

	$router->group('', function (Router $router) {
		$entretien = new EntretienController();
		$router->get('/gestionnaire/entretiens', [$entretien, 'getAllForManager']);
		$router->get('/gestionnaire/entretiens/@id', [$entretien, 'findForManager']);
		$router->post('/gestionnaire/entretiens/@id/statut', [$entretien, 'updateStatusForManager']);
	}, [new RoleMiddleware(['gestionnaire'])]);

	$router->group('', function (Router $router) {
		$admin = new AdminController();
		$typeEntretien = new TypeEntretienController();
		$router->get('/admin', [$admin, 'dashboard']);
		$router->get('/admin/entretiens-en-retard', [$admin, 'overdueEntretiens']);
		$router->get('/admin/users', [$admin, 'users']);
		$router->post('/admin/users/@id/role', [$admin, 'updateUserRole']);
		$router->get('/admin/types-entretien', [$typeEntretien, 'index']);
		$router->get('/admin/types-entretien/corbeille', [$typeEntretien, 'trash']);
		$router->get('/admin/types-entretien/nouveau', [$typeEntretien, 'createForm']);
		$router->post('/admin/types-entretien/creer', [$typeEntretien, 'create']);
		$router->get('/admin/types-entretien/@id/supprimer', [$typeEntretien, 'deleteConfirm']);
		$router->post('/admin/types-entretien/@id/supprimer', [$typeEntretien, 'moveToTrash']);
		$router->post('/admin/types-entretien/@id/restaurer', [$typeEntretien, 'restore']);
		$router->get('/admin/types-entretien/@id/suppression-definitive', [$typeEntretien, 'permanentDeleteConfirm']);
		$router->post('/admin/types-entretien/@id/suppression-definitive', [$typeEntretien, 'permanentDelete']);
		$router->get('/admin/journal', [$admin, 'journal']);
		$router->get('/admin/corbeille', [$admin, 'corbeille']);
		$router->post('/admin/corbeille/@id/restaurer', [$admin, 'corbeilleRestaurer']);
		$router->post('/admin/corbeille/@id/supprimer-definitif', [$admin, 'corbeilleSupprimerDefinitif']);
	}, [new RoleMiddleware(['admin'])]);
}, [SecurityHeadersMiddleware::class]);
