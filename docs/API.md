# API commandes — réponses aux étapes 9 et 10

Base : `http://localhost:8000` · Ressource : `commande`
(`id`, `client_id`, `montant`, `statut`, `date_cmd`, `date_livraison_prevue`, `notes`)
Statuts possibles : `en_attente`, `confirmee`, `en_preparation`, `expediee`, `livree`, `annulee`
État : v1 en place dans le code — v2 et partie 10 détaillées ci-dessous, à implémenter selon ce document.

---

## Étape 9 — Q1. Routes de chaque version

### v1 (`/api/v1`, dépréciée)

| Verbe | Adresse | Description | Codes |
|---|---|---|---|
| GET | `/api/v1/commandes` | Liste toutes les commandes | `200` |
| GET | `/api/v1/commandes/@id` | Une commande | `200`, `404` |
| POST | `/api/v1/commandes` | Créer | `201` (+ `Location`), `400` |
| PUT | `/api/v1/commandes/@id` | Modifier | `200`, `400`, `404` |
| DELETE | `/api/v1/commandes/@id` | Supprimer | `204` (vide), `404` |

### v2 (`/api/v2`, stable)

| Verbe | Adresse | Description | Codes |
|---|---|---|---|
| GET | `/api/v2/commandes?page=1&limite=10&statut=livree` | Liste paginée + filtre statut | `200` |
| GET | `/api/v2/commandes/@id` | Une commande (format v2) | `200`, `404` |
| POST | `/api/v2/commandes` | Créer (entrée v2 : `montant:{valeur,devise}`, `date_commande`) | `201` (+ `Location`), `400` |
| PUT | `/api/v2/commandes/@id` | Modifier | `200`, `400`, `404` |
| DELETE | `/api/v2/commandes/@id` | Supprimer | `204` (vide), `404` |

Toute autre adresse sous `/api/...` (ex. `/api/v9/commandes`) : `404` en JSON.

---

## Étape 9 — Q2. Un exemple `curl` + réponse par route

### GET liste
#### V1
```bash
curl -s http://localhost:8000/api/v1/commandes
```

```json
[{"id":1,"client_id":2,"montant":128000,"statut":"livree","date_cmd":"2026-11-15","date_livraison_prevue":"2026-11-20","notes":"Livraison \u00e0 domicile"},{"id":2,"client_id":3,"montant":85000,"statut":"payee","date_cmd":"2026-11-28","date_livraison_prevue":"2026-12-05","notes":""},{"id":3,"client_id":4,"montant":270000,"statut":"en_preparation","date_cmd":"2026-12-01","date_livraison_prevue":"2026-12-10","notes":"Urgent"},{"id":4,"client_id":2,"montant":180000,"statut":"en_attente","date_cmd":"2026-12-05","date_livraison_prevue":null,"notes":""},{"id":5,"client_id":5,"montant":350000,"statut":"confirmee","date_cmd":"2026-12-03","date_livraison_prevue":"2026-12-12","notes":"Paiement \u00e0 la livraison"}]
```
#### V2

```bash
curl -s "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=livree"
```

```json
{"data":[{"id":1,"client":2,"montant":{"valeur":128000,"devise":"MGA"},"statut":"livree","date_commande":"2026-11-15"}],"meta":{"page":1,"limite":5,"total":1}}
```

### GET une commande
####V1
```bash
curl -s http://localhost:8000/api/v1/commandes/1
```

```bash
{"success":"Commande trouvee","commande":{"id":1,"client_id":2,"montant":128000,"statut":"livree","date_cmd":"2026-11-15","date_livraison_prevue":"2026-11-20","notes":"Livraison \u00e0 domicile"}}
```

#### V2
```bash
curl -s http://localhost:8000/api/v2/commandes/1
```

```bash
{"data":{"id":1,"client":2,"montant":{"valeur":128000,"devise":"MGA"},"statut":"livree","date_commande":"2026-11-15"}}
```

Introuvable (même principe en v2, format d'erreur v2) :

```bash
curl -i -s http://localhost:8000/api/v1/commandes/99999
```

```bash
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:49:13 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=1vq72hl19tebvvjqa8u455m8sv; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=e635d4a309; expires=Thu, 16 Dec 2027 10:49:13 GMT; Max-Age=31557600; path=/; HttpOnly
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

{"erreur":"Commande inexistante"}
```

### POST créer

```bash
curl -i -s -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id":2,"montant":15000,"statut":"en_attente","date_cmd":"2026-12-15","date_livraison_prevue":"2026-12-18","notes":"Test"}'
```

```http
HTTP/1.1 201 Created
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:52:24 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=6flki1agf9h8i9j1v3osuecq8n; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=6557e34a5b; expires=Thu, 16 Dec 2027 10:52:24 GMT; Max-Age=31557600; path=/; HttpOnly
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Location: /api/v1/commandes/$id
Content-Type: application/json

{"success":"Commande cree","commande":{"id":6,"client_id":2,"montant":15000,"statut":"en_attente","date_cmd":"2026-12-15","date_livraison_prevue":"2026-12-18","notes":"Test"}}
```

En v2, on envoie `montant` en objet et `date_commande` ; réponse `201` + `Location: /api/v2/commandes/@id`, commande au format v2 ci-dessus.

Données invalides (exemple v1 / v2) :
#### V1
```bash
curl -i -s -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" -d '{"client_id":"","montant":-5}'
```

```bash
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:53:17 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=o53i2en5235o6miup3idnj0du1; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=1b84259be5; expires=Thu, 16 Dec 2027 10:53:17 GMT; Max-Age=31557600; path=/; HttpOnly
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

{"erreur":"Donn\u00e9es invalides","details":{"client":"obligatoire","montant":"entier positif attendu","statut":"statut non autoris\u00e9","date_cmd":"obligatoire","date_livraison_prevue":"obligatoire"}}
```
#### V2
```bash
curl -i -s -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" -d '{"client_id":0,"montant":-5}'
```
```bash
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:55:25 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=v2bfi3ots3437n2oa92q389fls; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=f4fa4d7ca4; expires=Thu, 16 Dec 2027 10:55:25 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":{"code":"VALIDATION","message":"Donn\u00e9es invalides","champs":{"client":"obligatoire","montant":"entier positif attendu","statut":"statut non autoris\u00e9","date_cmd":"obligatoire","date_livraison_prevue":"obligatoire"}}}
```
### PUT modifier

```bash
curl -i -s -X PUT http://localhost:8000/api/v1/commandes/6 \
  -H "Content-Type: application/json" \
  -d '{"client_id":2,"montant":18000,"statut":"confirmee","date_cmd":"2026-12-15","date_livraison_prevue":"2026-12-18","notes":"Test"}'
```

```bash
HTTP/1.1 200 OK
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:56:42 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=8d5pogdc72tk8hnjfjl8mnspad; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=eb735054e6; expires=Thu, 16 Dec 2027 10:56:42 GMT; Max-Age=31557600; path=/; HttpOnly
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

true
```
### DELETE supprimer

```bash
curl -i -s -X DELETE http://localhost:8000/api/v1/commandes/6
```

```bash
HTTP/1.1 204 No Content
Host: localhost:8000
Date: Wed, 16 Dec 2026 04:57:25 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=h4ri911qjb6m97939ljo3g2r44; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=34755640fb; expires=Thu, 16 Dec 2027 10:57:25 GMT; Max-Age=31557600; path=/; HttpOnly
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json
```

---

## Étape 9 — Q3. Différences v1 / v2

| # | Sujet | v1 | v2 |
|---|---|---|---|
| 1 | Liste | `[ {...} ]` | `{ "data": [...], "meta": {page, limite, total} }` |
| 2 | Date | `date_cmd` | `date_commande` |
| 3 | Montant | `15000` | `{ "valeur": 15000, "devise": "MGA" }` |
| 4 | Pagination | aucune | `?page=1&limite=10` + `meta` |
| 5 | Filtre | aucun | `?statut=livree` |
| 6 | Erreur | `{ "erreur": "message" }` | `{ "erreur": { "code", "message", "champs" } }` |
| — | En-têtes | `Deprecation`, `Sunset`, `Link` successor-version | `X-API-Version: 2` (étape 10) |

Inchangé entre v1 et v2 : adresses, codes HTTP, validation, champs
`id`, `client_id`, `statut`, `date_livraison_prevue`, `notes`.
Le projet garde `client_id` (le TP générique utilise `client` en texte).

---

## Étape 9 — Q4. Calendrier v1

| Quand | Quoi |
|---|---|
| Dès la mise en production de la v2 | v1 **dépréciée** : chaque réponse v1 porte `Deprecation: true`, `Sunset: Wed, 30 Jun 2027 23:59:59 GMT`, `Link: </api/v2/commandes>; rel="successor-version"` |
| **30 juin 2027, 23:59:59 GMT** | **Retrait de la v1** (`Sunset`) : les routes `/api/v1/...` sont supprimées |

Vérifier :

```bash
curl -i -s http://localhost:8000/api/v1/commandes | head -n 12
# Deprecation / Sunset / Link doivent apparaître
```

---

## Étape 9 — Q5. Migrer un client v1 → v2 (5 lignes)

1. Remplacer `/api/v1/commandes` par `/api/v2/commandes`.
2. Lire la liste dans `data` ; paginer avec `?page=&limite=` et `meta.total`.
3. Lire `montant.valeur` (MGA) et `date_commande` au lieu de `montant` et `date_cmd`.
4. Lire les erreurs dans `erreur.champs` (détail par champ).
5. Tester, puis quitter la v1 avant le 30 juin 2027.

---

## Étape 10 — Réponses aux 5 prolongements

### 1. `GET /api` : versions disponibles

```bash
curl -s http://localhost:8000/api
```

```json
{"versions":[{"version":"1","base":"/api/v1","etat":"dépréciée","date_retrait":"2027-06-30"},{"version":"2","base":"/api/v2","etat":"stable"}]}
```

À coder : une route `GET /api` dans `app/api/routes.php` (aucune SQL).

### 2. En-tête `X-API-Version`

Valeur `1` sur les réponses v1, `2` sur les réponses v2 (y compris les erreurs).

```bash
curl -i -s http://localhost:8000/api/v2/commandes/1 | head -n 8
# X-API-Version: 2
```

À coder : middleware « version » ajouté au groupe `/api/v1` et `/api/v2` (3ᵉ argument de `Flight::group`), comme le middleware de dépréciation.

### 3. Version choisie par l'en-tête `Accept`

Mêmes adresses sans préfixe, version selon l'en-tête :

```bash
curl -s http://localhost:8000/api/commandes -H "Accept: application/vnd.car-ing.v2+json"
curl -s http://localhost:8000/api/commandes -H "Accept: application/vnd.car-ing.v1+json"
```

| `Accept` | Réponse |
|---|---|
| `...vnd.car-ing.v2+json` | Format v2 + `X-API-Version: 2` |
| `...vnd.car-ing.v1+json` | Format v1 + en-têtes de dépréciation |
| `application/json`, `*/*` ou absent | v2 par défaut (dernière version stable) |
| version inconnue (ex. `v9`) | `406` JSON : `{"erreur":"Version d'API non prise en charge"}` |

L'URL avec `/v1` ou `/v2` reste prioritaire sur l'en-tête.
À coder : lire `Accept` dans le routage et déléguer aux contrôleurs v1/v2 existants (aucune SQL ajoutée).

### 4. Tests automatiques anti-régression

Fichiers : `tests/v1.sh` et `tests/v2.sh` (au moins 6 appels `curl` chacun).
Ils **échouent** (code de sortie ≠ 0) si un champ v1 change. Exemple de vérifications v1 :

- liste : tableau nu ; clés exactes par commande : `id, client_id, montant, statut, date_cmd, date_livraison_prevue, notes` ;
- `montant` est un entier en v1 (pas un objet) et il n'y a pas de clé `date_commande` ;
- `POST` valide → `201` + `Location` ; `POST` invalide → `400 {"erreur":"..."}` ;
- `PUT` → `200` ; `DELETE` → `204` vide, puis `GET` → `404` ;
- en-têtes `Deprecation/Sunset/Link` présents en v1, absents en v2.

```bash
BASE=http://localhost:8000/api/v1 bash tests/v1.sh; echo "code: $?"
```

### 5. OpenAPI + Swagger UI

- `docs/openapi.yaml` : décrit les routes des §Q1 (schémas `CommandeV1` / `CommandeV2`, enveloppe v2 `{data, meta}`, erreurs v1/v2).
- `GET /api/docs` : page Swagger UI qui charge `/api/openapi.yaml`.
- `GET /api/openapi.yaml` : sert le fichier en `application/yaml`.

```bash
curl -s http://localhost:8000/api/openapi.yaml | head -n 5
curl -s -o /dev/null -w '%{http_code}\n' http://localhost:8000/api/docs   # attendu : 200
```
