<?php
namespace app\api\v2;

use app\api\Reponse;
use app\models\CommandeModel;
use Flight;


class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        return [
            'id'            => (int) ($c['id'] ?? 0),
            'client'        => isset($c['client_id']) ? (int) $c['client_id'] : null,
            'montant'       => ['valeur' => (int) ($c['montant'] ?? 0), 'devise' => 'MGA'],
            'statut'        => $c['statut'] ?? null,
            'date_commande' => $c['date_cmd'] ?? null,
        ];
    }
}