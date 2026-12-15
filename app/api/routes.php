<?php

use app\api\v1\CommandeControllerV1;
use app\api\v2\CommandeControllerV2;
use app\api\Reponse;
use flight\Engine;
use flight\net\Router;
use app\api\DeprecationMiddleware;

/** 
 * @var Router $router 
 * @var Engine $app
 */
Flight::map('notFound', function () use ($app) {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        // page 404 HTML existante
        $app->response()->status(404);

        Flight::render('errors/error', [
            'statusCode' => 404,
            'title' => t('page_introuvable'),
            'message' => t('page_introuvable_message'),
            'baseUrl' => defined('BASE_URL') ? BASE_URL . '/' : '/',
            'nonce' => (string) $app->get('csp_nonce'),
        ]);

    }
});

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id',  [CommandeControllerV1::class, 'supprimer']);
    Flight::route('POST /commandes', [CommandeControllerV1::class, 'creer']);
}, [new DeprecationMiddleware()]);


Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',      [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV2::class, 'lire']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV2::class, 'modifier']);
    Flight::route('DELETE /commandes/@id',  [CommandeControllerV2::class, 'supprimer']);
    Flight::route('POST /commandes', [CommandeControllerV2::class, 'creer']);
});
