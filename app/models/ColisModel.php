<?php
namespace app\models;

use Flight;
use PDO;

class ColisModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
    
    public function getPrixParKilo($idcolis, $qtte) {
        $stmt = $this->db->prepare("select prixKilo from liv_colis where idcolis= :id");
        $stmt->bindValue(':id', (int) $idcolis, PDO::PARAM_INT);
        $stmt->execute();
        $colis = $stmt->fetch(PDO::FETCH_ASSOC);
        $prixFinal = $colis['prixKilo'] * $qtte;
        return $prixFinal;
    }

    public function getColis() {
        $stmt = $this->db->prepare("select * from liv_colis");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>