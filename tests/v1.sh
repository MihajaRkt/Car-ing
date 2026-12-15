#!/bin/bash
# Test de non-regression pour l'API v1 des commandes
BASE=http://localhost:8000/api/v1

echo "=== Test v1: liste des commandes ==="
curl -s "$BASE/commandes" > /tmp/v1_liste.json
cat /tmp/v1_liste.json
echo ""

echo "=== Test v1: commande par ID (existant) ==="
curl -s "$BASE/commandes/1" > /tmp/v1_une.json
cat /tmp/v1_une.json
echo ""

echo "=== Test v1: commande par ID (inexistant, 404) ==="
curl -s -o /dev/null -w "%{http_code}" "$BASE/commandes/99999"
echo ""

echo "=== Test v1: creation de commande ==="
curl -s -X POST "$BASE/commandes" \
  -H "Content-Type: application/json" \
  -d '{"client_id":2,"montant":15000,"statut":"en_attente","date_cmd":"2026-12-15","date_livraison_prevue":"2026-12-20","notes":"Test"}' \
  > /tmp/v1_creer.json
cat /tmp/v1_creer.json
echo ""

echo "=== Test v1: modification de commande ==="
curl -s -X PUT "$BASE/commandes/1" \
  -H "Content-Type: application/json" \
  -d '{"client_id":2,"montant":20000,"statut":"confirmee","date_cmd":"2026-12-15","date_livraison_prevue":"2026-12-20","notes":"Modifie"}' \
  > /tmp/v1_modifier.json
cat /tmp/v1_modifier.json
echo ""

echo "=== Test v1: suppression de commande ==="
curl -s -o /dev/null -w "%{http_code}" -X DELETE "$BASE/commandes/1"
echo ""

echo "=== Tests v1 termines ==="
