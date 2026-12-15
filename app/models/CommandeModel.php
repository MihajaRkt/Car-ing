<?php
namespace app\models;

use Flight;
use PDO;

class CommandeModel
{
    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $pdo = Flight::db();
        $sql = 'SELECT * FROM commande';
        $params = [];
        if ($statut !== null) {
            $sql .= ' WHERE statut = ?';
            $params[] = $statut;
        }
        $sql .= ' ORDER BY id';
        if ($limite !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = (int) $limite;
            $params[] = (int) $decalage;
        }
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        $sql = 'SELECT COUNT(*) AS total FROM commande';
        $params = [];
        if ($statut !== null) {
            $sql .= ' WHERE statut = ?';
            $params[] = $statut;
        }
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public static function trouver(int $id)
    {
        // TODO : requête préparée, retourne null si absent
        $pdo = Flight::db();
        $st = $pdo->prepare("SELECT * FROM commande where id = ?");
        $st->execute([(string) $id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public static function creer(array $data)
    {
        // TODO : INSERT, retourne l'id créé
        $pdo = Flight::db();
        $st = $pdo->prepare("
      INSERT INTO commande(client_id, montant, statut, date_cmd, date_livraison_prevue, notes)
      VALUES(?,?,?,?,?,?)
    ");
        $st->execute([
            $data['client_id'],
            $data['montant'],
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
                montant = ?, 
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
            (int) ($data['montant'] ?? 0),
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
        $st = $pdo->prepare("DELETE FROM commande where id = ?");
        if ($st === false) {
            return false;
        }

        $st->execute([(string) $id]);

        return true;
    }

    public static function valider(array $data): array
    {
        $erreurs = [];
        if (empty($data['client_id']))
            $erreurs['client'] = 'obligatoire';
        if (!isset($data['montant']) || $data['montant'] < 0)
            $erreurs['montant'] = 'entier positif attendu';

        $statutDispo = ['en_attente', 'confirmee', 'en_preparation', 'expediee', 'livree', 'annulee'];
        if (!isset($data['statut']) || !in_array($data['statut'], $statutDispo, true)) {
            $erreurs['statut'] = 'statut non autorisé';
        }

        if (empty($data['date_cmd'])) {
            $erreurs['date_cmd'] = 'obligatoire';
        } else {
            $d = \DateTime::createFromFormat('Y-m-d', $data['date_cmd']);
            if (!$d || $d->format('Y-m-d') !== $data['date_cmd']) {
                $erreurs['date_cmd'] = 'format AAAA-MM-JJ attendu';
            }
        }

        if (empty($data['date_livraison_prevue'])) {
            $erreurs['date_livraison_prevue'] = 'obligatoire';
        } else {
            $d = \DateTime::createFromFormat('Y-m-d', $data['date_livraison_prevue']);
            if (!$d || $d->format('Y-m-d') !== $data['date_livraison_prevue']) {
                $erreurs['date_livraison_prevue'] = 'format AAAA-MM-JJ attendu';
            }
        }

        // TODO : statut parmi une liste autorisée, date au format AAAA-MM-JJ
        return $erreurs;
    }
}