<?php
namespace app\models;

use Flight;
use PDO;

class LivreurModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
    
    public function getSalary($id) {
        $stmt = $this->db->prepare("select salaire from liv_livreurs where idlivreur= :id");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        $salaire = $stmt->fetch(PDO::FETCH_ASSOC);
        return $salaire['salaire'];
    }

    public function getLivreurs() {
        $stmt = $this->db->prepare("select * from liv_livreurs");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>