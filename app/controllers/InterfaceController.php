<?php
namespace app\controllers;

use app\controllers\VehiculeController;
use app\controllers\LivreurController;
use app\controllers\ColisController;

use Flight;

class InterfaceController {

    public function getAll()
    {
        $vehicule = new VehiculeController();
        $lv = $vehicule->getVehicules();

        $livreur = new LivreurController();
        $ll = $livreur->getLivreurs();

        $colis = new ColisController();
        $lc = $colis->getColis();

        $zone = new ZoneController();
        $lz = $zone->getZone();

        $statue = new StatueController();
        $ls = $statue->getStatues();
        Flight::render('index', ['listeVehicules' => $lv, 'listeLivreurs' => $ll, 'listeColis' => $lc, 'listeZone' => $lz, 'listeStatues' => $ls]);
    }
}