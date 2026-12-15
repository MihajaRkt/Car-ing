<?php

namespace app\api\v1;

use app\api\Reponse;
use app\models\CommandeModel;
use Flight;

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

        Flight::json($response, 200);
    }

    public static function creer(): void
    {
        $data = Flight::request()->data->getData();

        if (empty($data['client_id'])) {
            Reponse::erreur("client_id est obligatoire", 400);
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

        Flight::response()->header('Location', '/api/v1/commandes/' . $id);
        Flight::json($response, 201);
    }
}
