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
.read database/seed.sql
PRAGMA foreign_keys = ON;
PRAGMA foreign_key_check;
SQL
```

Cette commande exécute d'abord `schema.sql`, qui supprime puis recrée toutes les
tables, puis `seed.sql`, qui insère les données de démonstration et l'historique
initial. Les changements de statut effectués depuis l'application sont ensuite
insérés dans `entretienVehiculeHistorique` et `historiqueStatut`.

`PRAGMA foreign_key_check` ne doit afficher aucune ligne. Les comptes de
démonstration utilisent tous le mot de passe `test` :

| Rôle | Adresse |
| --- | --- |
| Administrateur | `admin@test.mg` |
| Client | `marie@test.mg` |
| Gestionnaire | `marc@test.mg` |
| Visiteur | `visiteur@test.mg` |

## Lancer le projet

Configurez l'origine publique des liens de compte et l'adresse expéditrice dans
`app/config/config.php` (`app.base_url` et `mail.from`) ou définissez
`APP_BASE_URL` et `MAIL_FROM` dans l'environnement. Les e-mails utilisent le
transport `mail()` de PHP : un MTA/sendmail fonctionnel doit donc être configuré.
En local, les valeurs par défaut sont `http://localhost:8000` et
`no-reply@localhost.localdomain`.

```sh
composer start
```

Ouvrir ensuite <http://localhost:8000>.

## Corbeille des types d'entretien

Depuis **Administration → Types d'entretien → Corbeille**, un administrateur
peut restaurer un type ou demander sa suppression définitive. La mise à la
corbeille masque le type des nouveaux formulaires sans modifier les entretiens
historiques qui y font référence. Une restauration réactive uniquement le type;
les entretiens et leur historique restent inchangés. La suppression définitive
est refusée tant qu'un entretien utilise encore ce type. Les mises à la
corbeille, restaurations et suppressions définitives sont inscrites au journal
administrateur.

## Vérifier les adresses e-mail

1. Créez un compte avec une adresse de test. La page confirme la création et le
   message envoyé contient un lien valable 24 heures.
2. Essayez de vous connecter avant d'ouvrir le lien : l'accès est refusé et la
   page propose de renvoyer le lien. Le renvoi est limité à une demande par
   minute et son message ne révèle pas si l'adresse possède un compte.
3. Ouvrez le lien reçu puis connectez-vous : l'accès aux pages protégées est
   maintenant autorisé.
4. Depuis le profil, demandez un changement d'adresse. Vérifiez que l'ancienne
   adresse reste affichée et utilisable jusqu'à l'ouverture du lien envoyé à la
   nouvelle adresse. Après confirmation, reconnectez-vous avec la nouvelle.
5. Essayez le lien expiré ou déjà utilisé : il doit être refusé. Un changement
   d'adresse en attente peut également être renvoyé ou annulé depuis sa page.

Pour tester l'échec d'envoi, arrêtez ou désactivez le transport mail local :
l'application doit indiquer que le compte/la demande a été créé(e), mais que
l'e-mail n'a pas été envoyé. Les jetons ne sont pas écrits dans les journaux.

