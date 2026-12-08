# Car-ing

## Installation

Prérequis : PHP avec les extensions `pdo_sqlite` et `mbstring`, Composer et la
commande SQLite `sqlite3`.

Depuis la racine du projet :

```sh
composer install
cp -n app/config/config_sample.php app/config/config.php
```

Le fichier `app/config/config.php` doit utiliser le fichier SQLite `database.sqlite`
à la racine du projet.

## Initialiser la base de données de test

La commande ci-dessous recrée les tables et remplace les données déjà présentes
dans `database.sqlite`. Elle est à exécuter depuis la racine du projet :

```sh
sqlite3 -bail database.sqlite <<'SQL'
PRAGMA foreign_keys = OFF;
.read database/schema.sql
PRAGMA foreign_keys = ON;
.read database/seed.sql
PRAGMA foreign_key_check;
SQL
```

`PRAGMA foreign_key_check` ne doit afficher aucune ligne. Les comptes de
démonstration utilisent tous le mot de passe `password123` :

| Rôle | Adresse |
| --- | --- |
| Administrateur | `admin@test.mg` |
| Client | `marie@test.mg` |
| Gestionnaire | `marc@test.mg` |
| Visiteur | `visiteur@test.mg` |

## Lancer le projet

```sh
composer start
```

Ouvrir ensuite <http://localhost:8000>.

