<?php
namespace app\models;

use Flight;
use PDO;

class CommandeModel
{
    public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM commandes ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id)
    {
        // TODO : requête préparée, retourne null si absent
        $pdo = Flight::db();
        $st = $pdo->prepare("SELECT * FROM commandes where id = ?");
        $st->execute([(string) $id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public static function creer(array $data)
    {
        // TODO : INSERT, retourne l'id créé
        $pdo = Flight::db();
        $st = $pdo->prepare("
      INSERT INTO commande(client_id, montant_total, statut, date_cmd, date_livraison_prevue, notes)
      VALUES(?,?,?,?,?,?)
    ");
        $st->execute([
            $data['client_id'],
            $data['montant_total'],
            $data['statut'],
            $data['date_cmd'],
            $data['date_livraison_prevue'],
            $data['notes']
        ]);
        return $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data) 
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
        $pdo = Flight::db();
        $sql = "UPDATE commande 
            SET client_id = ?, 
                montant_total = ?, 
                statut = ?, 
                date_cmd = ?, 
                date_livraison_prevue = ?, 
                notes = ?
            WHERE id = ?";

        $st = $pdo->prepare($sql);
        if ($st === false) {
            return false;
        }

        return $st->execute([
            (int) $data['client_id'],
            (int) ($data['montant_total'] ?? 0),
            $data['statut'] ?? 'en_attente',
            $data['date_cmd'] ?? date('Y-m-d H:i:s'),
            $data['date_livraison_prevue'] ?? null,
            $data['notes'] ?? null,
            $id
        ]);
    }

    public static function supprimer(int $id)
    {
        // TODO : DELETE
        $pdo = Flight::db();
        $st = $pdo->prepare("DELETE FROM commandes where id = ?");
        if ($st === false) {
            return false;
        }

        $st->execute([(string) $id]);

        return true;
    }
}