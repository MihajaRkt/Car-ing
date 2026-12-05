<?php
namespace app\controllers;

use app\models\LivreurModel;
use Flight;

class LivreurController {
    public function getLivreurs() {
        $livreurs=new LivreurModel(Flight::db());
        $vs = $livreurs->getLivreurs();
        return $vs;
    }
}