<?php

namespace app\api\v1;

use app\api\Reponse;
use app\models\CommandeModel;
use Flight;
use flight\net\Response;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = CommandeModel::lister();
        $liste = array_map([CommandePresenterV1::class, 'presenter'], $liste);
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreur("Commande inexistante", 404);
            return;
        }

        $response = [
            "success" => "Commande trouvee",
            "commande" => $commande,
        ];

        Reponse::ok($response, 200);
    }

    public static function modifier(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreur("Commande inexistante", 404);
            return;
        }

        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if (!empty($erreurs)) {
            Flight::json([
                'erreur' => 'Données invalides',
                'details' => $erreurs
            ], 400);
            return;
        }

        $nouveau = CommandeModel::modifier($id, $data);

        Reponse::ok($nouveau, 200);
    }

    public static function supprimer(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreur("Commande inexistante", 404);
            return;
        }
        CommandeModel::supprimer($id);

        Reponse::ok("Commande supprimee", 204);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if (!empty($erreurs)) {
            Flight::json([
                'erreur' => 'Données invalides',
                'details' => $erreurs
            ], 400);
            return;
        }

        $id = CommandeModel::creer($data);
        if (!$id) {
            Reponse::erreur("Commande non cree", 400);
            return;
        }

        $commande = CommandeModel::trouver((int) $id);

        $response = [
            "success" => "Commande cree",
            "commande" => $commande,
        ];

        Flight::response()->header('Location', '/api/v1/commandes/$id');
        Flight::json($response, 201);
    }
}
