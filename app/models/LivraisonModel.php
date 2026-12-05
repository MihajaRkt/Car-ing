<?php

namespace app\models;

use Flight;
use PDO;

class LivraisonModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getLivraisons()
    {
        $stmt = $this->db->prepare("SELECT l.idlivraison,
        lr.nom AS livreur, v.nom AS vehicule, c.nom AS colis,
        l.zoneDepart, l.zoneArrivee, l.depart, l.arrivee, l.idstatus 
    FROM liv_livraison l

    JOIN liv_livreurs  lr ON l.idlivreur  = lr.idlivreur
    JOIN liv_vehicules v  ON l.idvehicule = v.idvehicule
    JOIN liv_colis     c  ON l.idcolis    = c.idcolis;
    ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertLivraison($data)
    {
        $colis = new ColisModel(Flight::db());
        $ca = $colis->getPrixParKilo($data['colis'], $data['affaire']);

        $livreur = new LivreurModel((Flight::db()));
        $salaire = $livreur->getSalary($data['livreur']);

        $sql = "INSERT INTO liv_livraison
            (idlivreur, idvehicule, zoneArrivee, idcolis, depart, arrivee, idstatus, coupRevient, chiffreAffaire, salaire)
            VALUES
            (:livreur, :vehicule, :zoneA, :colis, TIMESTAMP(:depart_date, :depart_heure),TIMESTAMP(:arrivee_date, :arrivee_heure), :stat, :revient, :affaire, :salaire)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':livreur'        => $data['livreur'],
            ':vehicule'       => $data['vehicule'],
            ':zoneA'          => $data['zone'],
            ':colis'          => $data['colis'],
            ':depart_date'    => $data['depart_date'],
            ':depart_heure'   => $data['depart_heure'],
            ':arrivee_date'   => $data['arrivee_date'],
            ':arrivee_heure'  => $data['arrivee_heure'],
            ':stat'           => $data['statue'],
            ':revient'           => $data['revient'],
            ':affaire'           => $ca,
            ':salaire'           => $salaire,
        ]);
    }
}
