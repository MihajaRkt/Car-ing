<?php

namespace app\controllers;

use app\models\LivraisonModel;
use Flight;

class LivraisonController
{

    public function getLivraison()
    {
        $liv = new LivraisonModel(Flight::db());
        $livr = $liv->getLivraisons();
        return $livr;
    }
    
    public function getDataLivraison()
    {

        $data = [
            'livreur'        => Flight::request()->data->chauffeur,
            'colis'          => Flight::request()->data->colis,
            'vehicule'       => Flight::request()->data->vehicule,
            'zone'           => Flight::request()->data->zone,

            'depart_date'    => Flight::request()->data->depart,
            'arrivee_date'   => Flight::request()->data->arrivee,

            'depart_heure'   => Flight::request()->data->heure_depart,
            'arrivee_heure'  => Flight::request()->data->heure_arrivee,

            'statue'         => Flight::request()->data->statue,

            'revient' => Flight::request()->data->revient,
            'affaire' => Flight::request()->data->affaire
        ];

        $trajet = new LivraisonModel(Flight::db());
        $trajet->insertLivraison($data);

        Flight::redirect(BASE_URL . "/");
    }
}
