# Tests - Mot de passe oublié

## État actuel : **NON IMPLÉMENTÉ**

Aucune des fonctionnalités de réinitialisation de mot de passe n'est présente dans le code.

---

## Tableau de suivi des tests

| Test | Résultat attendu | Résultat constaté |
|------|------------------|-------------------|
| Jeton de réinitialisation expiré | Refusé avec un message clair | ❌ Non testé - fonctionnalité absente (pas de table `password_reset_tokens`, pas de tokens, pas d'expiration) |
| Jeton de réinitialisation déjà utilisé | Refusé | ❌ Non testé - fonctionnalité absente (pas de logique de marquage `used`) |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | ❌ Non testé - fonctionnalité absente (pas de route `/mdp-forgot` ni `requestPasswordReset`) |
| Plusieurs demandes rapprochées | Limite appliquée | ❌ Non testé - fonctionnalité absente (pas de rate limiting) |
| Accès au journal avec un compte non administrateur | Refus (403) | ❓ À vérifier - existence d'une page "journal" à confirmer |
| Changement de statut non autorisé par un utilisateur | Refus | ❓ À vérifier - existence d'une gestion de statuts par utilisateur à confirmer |

---

## Implémentation requise pour passer les tests

### 1. Base de données (`database/schema.sql`)
```sql
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at INTEGER NOT NULL,
    used INTEGER NOT NULL DEFAULT 0,
    created_at INTEGER NOT NULL DEFAULT (strftime('%s', 'now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
```

### 2. Modèle (`app/models/UserModel.php`)
- `createPasswordResetToken(int $userId): string` — génère token 32 octets, hash bcrypt, expire 1h
- `validatePasswordResetToken(string $token): ?array` — vérifie non utilisé, non expiré, hash match
- `markPasswordResetTokenUsed(int $tokenId): void` — marque `used = 1`

### 3. Contrôleur (`app/controllers/AuthController.php`)
- `requestPasswordReset()` — GET/POST `/mdp-forgot`
- `showResetPasswordForm()` — GET `/auth/reset-password?token=...`
- `processResetPassword()` — POST `/auth/reset-password`

### 4. Routes (`app/config/routes.php`)
```php
$router->get('/mdp-forgot', [$auth, 'requestPasswordReset']);
$router->post('/mdp-forgot', [$auth, 'requestPasswordReset']);
$router->get('/auth/reset-password', [$auth, 'showResetPasswordForm']);
$router->post('/auth/reset-password', [$auth, 'processResetPassword']);
```

### 5. Vues
- `app/views/auth/password-forgot.php`
- `app/views/auth/password-forgot-sent.php`
- `app/views/auth/reset-password.php`

### 6. Rate limiting
- Table `password_reset_requests` (email, ip, requested_at)
- Max 3 demandes/heure par email ou IP

---

## Messages utilisateur (anti-énumération)

**Toujours afficher** : *"Si cet email existe dans notre base, un lien de réinitialisation a été envoyé."*

**Jamais** : *"Email inconnu"* ou *"Email envoyé à marie@test.mg"*



- Champ de suivi de la vérification (par exemple `email_verified_at`) 
- Lien de vérification envoyé à l'inscription 
- Renvoi possible du lien 
- Accès limité tant que l'adresse n'est pas vérifiée 
- Changement d'adresse : nouvelle adresse vérifiée avant remplacement 
- Ancienne adresse conservée jusqu'à la confirmation 
