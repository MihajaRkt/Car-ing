<?php
namespace app\models;

use Flight;
use PDO;

class CommandeModel
{
    public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM commande ORDER BY id')
                   ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id)
    {
        // TODO : requête préparée, retourne null si absent
    }

    public static function creer(array $data)
    {
        // TODO : INSERT, retourne l'id créé
    }

    public static function modifier(int $id, array $data) 
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
    }

    public static function supprimer(int $id)
    {
        // TODO : DELETE
    }
}