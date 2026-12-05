<?php
namespace app\controllers;

use app\models\StatueModel;
use Flight;

class StatueController {
    public function getStatues() {
        $st=new StatueModel(Flight::db());
        $vs = $st->getStatus();
        return $vs;
    }

    public function getStatuess() {
        $st=$this->getStatues();
        
        $livraison = new LivraisonController();
        $lv = $livraison->getLivraison();
        Flight::render('livraison-statue', ['lstatue' => $st, 'livraisons' => $lv]);
    }
}