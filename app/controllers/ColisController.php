<?php
namespace app\controllers;

use app\models\ColisModel;
use Flight;

class ColisController {
    public function getColis() {
        $colis=new ColisModel(Flight::db());
        $vs = $colis->getColis();
        return $vs;
    }
}