# Livraison

## Configuration de la pagination

La taille de page des entretiens est enregistrée dans `app_settings` sous la clé
`pagination_page_size`. Elle est créée avec la valeur par défaut `10` au premier
chargement de la liste. Pour la modifier, mettez à jour cette valeur dans SQLite,
par exemple :

```sql
UPDATE app_settings
SET setting_value = '20'
WHERE setting_key = 'pagination_page_size';
```

La valeur doit être un entier compris entre 1 et 100. La recherche compte et filtre
tous les entretiens correspondants en base, mais seules les lignes de la page demandée
sont chargées et affichées.
