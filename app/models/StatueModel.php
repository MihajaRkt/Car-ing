<?php
namespace app\models;

use Flight;
use PDO;

class StatueModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
    
    public function getStatus() {
        $stmt = $this->db->prepare("select * from liv_status");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>