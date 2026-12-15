# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | … |
| ETU 1 (numéro étudiant du membre 1) | … |
| Membre 2 (nom, prénom) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | … |
| Nom du projet | … |
| Adresse du dépôt Git | … |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [ ] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [ ] Vérification de l'adresse e-mail fonctionnelle
- [ ] Journal des actions sensibles consultable par l'administrateur
- [ ] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | ... | ... |
| 2 | Alertes du tableau de bord | À faire | … |
| 3 | Préférences de l'utilisateur | Terminé | 15/12/2026 |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [] | ... | ... |
| Restauration d'un élément | [] | ... | ... |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [] | ... | ... |
| Restauration et suppression définitive écrites dans le journal | [] | ... | ... |
| Règle appliquée aux données liées lors d'une restauration | [] | ... | ... |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**


**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**


---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte des entretiens en retard | [x] | 2026-12-13 |  |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 2026-12-13 |  |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 2026-12-13 |  |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-13 |  |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : Sans objet pour Car-ing : l'application ne gère ni produits ni quantités en stock.
- Critère d'une commande en retard : un entretien dont la date prévue est antérieure à aujourd'hui et dont le statut est « En attente » ou « En cours ». Les entretiens « Terminé » et « Annulé » sont exclus.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
-- Sans objet : le schéma Car-ing ne contient pas de table de produits ou de stock.
-- Une alerte de stock nécessiterait d'abord une fonctionnalité de gestion d'inventaire.
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 15/12/2026 | ETU 2 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 15/12/2026 | ETU 2 |
| Activation et désactivation des notifications | [x] | 15/12/2026 | ETU 2 |
| Préférences enregistrées côté serveur | [x] | 15/12/2026 | ETU 2 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 15/12/2026 | ETU 2 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les textes traduits sont organisés dans un fichier PHP unique `app/lang/translations.php` utilisant des tableaux associatifs où chaque clé correspond à un identifiant de traduction et la valeur est un tableau à deux éléments : `[français, anglais]` (ex: `'mes_vehicules' => ['Mes véhicules', 'My vehicles']`).

Une fonction globale `t(string $key)` est définie dans ce fichier pour récupérer la traduction selon la langue courante stockée dans `$GLOBALS['current_lang']` (définie dans `head.php` depuis la session utilisateur).

Justification :
- Simplicité : pas de dépendance externe, code natif PHP
- Performance : fichier inclus une seule fois, accès direct aux tableaux
- Maintenance facile : toutes les traductions centralisées dans un seul fichier
- Extensible : ajouter une langue = ajouter un élément dans chaque tableau

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | … | … |
| Saisie du formulaire conservée après l'échec | [ ] | … | … |
| Bouton pour réessayer | [ ] | … | … |
| Détection de l'état en ligne ou hors ligne | [ ] | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

…

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
