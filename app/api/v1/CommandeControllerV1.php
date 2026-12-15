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
}
