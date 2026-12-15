# Tests - Mot de passe oublié

## État actuel : **IMPLÉMENTÉ PARTIELLEMENT**

Les demandes passent par `/password-reset/request` et les jetons sont stockés
hachés, expirent après une heure et ne peuvent être réutilisés après leur
marquage comme utilisés. La limitation de fréquence des demandes de
réinitialisation reste à implémenter.

---

## Messages utilisateur (anti-énumération)

**Toujours afficher** un message générique qui ne révèle pas si l'adresse existe.
La page indique : *"Si l'adresse correspond à un compte, nous tenterons d'envoyer un lien de réinitialisation."*

**Jamais** : *"Email inconnu"* ou *"Email envoyé à marie@test.mg"*

## Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | ✅ Refusé en test SQLite isolé; l'interface affiche « Jeton invalide ou expiré. » |
| Jeton de réinitialisation déjà utilisé | Refusé | ✅ Après passage à `used = 1`, la validation ne retrouve plus le jeton. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | ✅ Vérifié dans le contrôleur : les deux chemins rendent la même page et le texte générique; aucune livraison d'e-mail n'a été vérifiée. |
| Plusieurs demandes rapprochées | Limite appliquée | ❌ Aucune limite pour les demandes de réinitialisation : chaque nouvelle demande peut créer un jeton et invalider le précédent. |
| Accès au journal avec un compte non administrateur | Refus (403) | ✅ Test HTTP avec une session client : `GET /admin/journal` retourne 403. |
| Changement de statut non autorisé par un utilisateur | Refus | ✅ Test HTTP avec une session client : `POST /gestionnaire/entretiens/1/statut` retourne 403. |

**Autres tests réalisés :** vérification du renvoi rapproché des jetons
d'e-mail et du maintien de l'ancienne adresse jusqu'à confirmation avec SQLite
isolé; lint PHP et `git diff --check` réussis. L'envoi réel n'a pas été testé :
`/usr/sbin/sendmail` est absent dans l'environnement.
## Corbeille des types d'entretien

- [x] Champ `deleted_at` et migration des bases existantes.
- [x] Écran de corbeille réservé à l'administrateur.
- [x] Restauration d'un type; les entretiens associés restent inchangés.
- [x] Suppression définitive réservée à l'administrateur et bloquée si un entretien référence encore le type.
- [x] Restauration et suppression définitive inscrites au journal dans la même transaction que l'action.
