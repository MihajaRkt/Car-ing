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

        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody ?: '', true);

        if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
            Reponse::erreur("JSON invalide", 400);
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
}


