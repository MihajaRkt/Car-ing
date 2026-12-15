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
            'id'            => (int) $c['id'],
            'client'        => $c['client'],
            'montant'       => ['valeur' => (int) $c['montant'], 'devise' => 'MGA'],
            'statut'        => $c['statut'],
            'date_commande' => $c['date_cmd'],
        ];
    }
}