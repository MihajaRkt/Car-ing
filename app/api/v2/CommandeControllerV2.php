<?php

namespace app\api\v2;

use app\api\Reponse;
use app\api\v2\CommandePresenterV2;
use app\models\CommandeModel;
use Flight;

class CommandeControllerV2
{
    public static function lister(): void
    {
        $req = Flight::request();

        $page = max(1, (int) ($req->query->page ?? 1));
        $limite = max(1, min(100, (int) ($req->query->limite ?? 10)));
        $statut = $req->query->statut ?? null;
        $decalage = ($page - 1) * $limite;

        $liste = CommandeModel::lister($statut, $limite, $decalage);
        $total = CommandeModel::compter($statut);

        $data = array_map([CommandePresenterV2::class, 'presenter'], $liste);

        Flight::json([
            'data' => $data,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
            ],
        ]);
    }

    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreurV2('NOT_FOUND', 'Commande inexistante', [], 404);
            return;
        }

        $data = CommandePresenterV2::presenter($commande);
        Reponse::ok(['data' => $data], 200);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurV2('VALIDATION', 'Corps JSON invalide', [], 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if (!empty($erreurs)) {
            Reponse::erreurV2('VALIDATION', 'Données invalides', $erreurs, 400);
            return;
        }

        $id = CommandeModel::creer($data);
        if (!$id) {
            Reponse::erreurV2('SERVER_ERROR', 'Commande non créée', [], 400);
            return;
        }

        $commande = CommandeModel::trouver((int) $id);
        $donnees = CommandePresenterV2::presenter($commande);

        Flight::response()->header('Location', '/api/v2/commandes/' . (string) $id);
        Flight::json(['data' => $donnees], 201);
    }

    public static function modifier(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreurV2('NOT_FOUND', 'Commande inexistante', [], 404);
            return;
        }

        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurV2('VALIDATION', 'Corps JSON invalide', [], 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if (!empty($erreurs)) {
            Reponse::erreurV2('VALIDATION', 'Données invalides', $erreurs, 400);
            return;
        }

        $nouveau = CommandeModel::modifier($id, $data);
        Reponse::ok(['data' => $nouveau], 200);
    }

    public static function supprimer(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null || !$commande) {
            Reponse::erreurV2('NOT_FOUND', 'Commande inexistante', [], 404);
            return;
        }

        CommandeModel::supprimer($id);
        Flight::response()->status(204);
    }
}
