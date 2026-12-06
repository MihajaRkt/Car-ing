<?php

namespace app\controllers;

use app\services\UserService;
use app\services\Validator;
use app\models\UserModel;

use Flight;
use Throwable;

class AuthController
{

    public function showLogin()
    {
        Flight::render('auth/login', [
            'values' => ['email' => '', 'password' => ''],
            'errors' => ['email' => '', 'password' => ''],
            'success' => false
        ]);
    }
    public static function showRegister()
    {
        Flight::render('auth/register', [
            'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
            'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
            'success' => false
        ]);
    }

    public static function validateRegisterAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $pdo  = Flight::db();
            $repo = new UserModel($pdo);

            $req = Flight::request();

            $input = [
                'nom' => $req->data->nom,
                'prenom' => $req->data->prenom,
                'email' => $req->data->email,
                'password' => $req->data->password,
                'confirm_password' => $req->data->confirm_password,
                'telephone' => $req->data->telephone,
            ];

            $res = Validator::validateRegister($input, $repo);

            Flight::json([
                'ok' => $res['ok'],
                'errors' => $res['errors'],
                'values' => $res['values'],
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            Flight::json([
                'ok' => false,
                'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
                'values' => []
            ]);
        }
    }

    public static function postRegister()
    {
        $pdo  = Flight::db();
        $repo = new UserModel($pdo);
        $svc  = new UserService($pdo);

        $req = Flight::request();

        $input = [
            'nom' => $req->data->nom,
            'prenom' => $req->data->prenom,
            'email' => $req->data->email,
            'password' => $req->data->password,
            'confirm_password' => $req->data->confirm_password,
            'telephone' => $req->data->telephone,
        ];

        $res = Validator::validateRegister($input, $repo);

        if ($res['ok']) {
            $svc->register($res['values'], (string)$input['password']);
            Flight::render('auth/register', [
                'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
                'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
                'success' => true
            ]);
            return;
        }

        Flight::render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }
}
