DROP TABLE IF EXISTS role;

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

DROP TABLE IF EXISTS users;

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    email_verified_at INTEGER,
    new_email TEXT,
    new_email_token_hash TEXT,
    new_email_token_expires_at INTEGER,
    password_hash TEXT NOT NULL,
    idrole INTEGER NOT NULL,
    telephone TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idrole) REFERENCES role (id)
);

DROP TABLE IF EXISTS login_attempts;

CREATE TABLE IF NOT EXISTS login_attempts (
    email TEXT PRIMARY KEY,
    failed_attempts INTEGER NOT NULL DEFAULT 0,
    locked_until INTEGER
);

DROP TABLE IF EXISTS password_reset_tokens;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at INTEGER NOT NULL,
    used INTEGER NOT NULL DEFAULT 0,
    created_at INTEGER NOT NULL DEFAULT (strftime('%s', 'now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

DROP TABLE IF EXISTS app_settings;

CREATE TABLE IF NOT EXISTS app_settings (
    setting_key TEXT PRIMARY KEY,
    setting_value TEXT NOT NULL
);

DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

DROP TABLE IF EXISTS marque;

CREATE TABLE marque (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

DROP TABLE IF EXISTS statutEntretien;

CREATE TABLE statutEntretien (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

DROP TABLE IF EXISTS typeEntretien;

CREATE TABLE typeEntretien (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    description TEXT NOT NULL,
    temps_estimation TEXT NOT NULL,
    prix INTEGER NOT NULL DEFAULT 0 CHECK (prix >= 0),
    deleted_at INTEGER
);

DROP TABLE IF EXISTS vehicule;

CREATE TABLE vehicule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    matricule TEXT NOT NULL DEFAULT '',
    categorie INTEGER,
    marque INTEGER,
    id_proprietaire INT NOT NULL,
    etat TEXT NOT NULL DEFAULT 'actif' CHECK (etat IN ('actif', 'supprime')),
    FOREIGN KEY (id_proprietaire) REFERENCES users (id),
    FOREIGN KEY (categorie) REFERENCES categorie (id),
    FOREIGN KEY (marque) REFERENCES marque (id)
);

DROP TABLE IF EXISTS paiement;

DROP TABLE IF EXISTS entretienVehicule;

CREATE TABLE entretienVehicule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vehicule INTEGER NOT NULL,
    id_user INT NOT NULL,
    id_gestionnaire INT,
    dateEntretien TEXT,
    typeEntretien INTEGER,
    statutEntretien INTEGER,
    FOREIGN KEY (vehicule) REFERENCES vehicule (id),
    FOREIGN KEY (id_user) REFERENCES users (id),
    FOREIGN KEY (id_gestionnaire) REFERENCES users (id),
    FOREIGN KEY (typeEntretien) REFERENCES typeEntretien (id),
    FOREIGN KEY (statutEntretien) REFERENCES statutEntretien (id)
);

CREATE TABLE paiement (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_entretien INTEGER NOT NULL UNIQUE,
    montant INTEGER NOT NULL CHECK (montant > 0),
    devise TEXT NOT NULL DEFAULT 'MGA',
    statut TEXT NOT NULL DEFAULT 'paye' CHECK (statut IN ('a_payer', 'paye')),
    date_paiement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_entretien) REFERENCES entretienVehicule (id)
);

DROP TABLE IF EXISTS entretienVehiculeHistorique;

CREATE TABLE entretienVehiculeHistorique (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idvehicule INTEGER NOT NULL,
    idstatutEntretien INTEGER,
    dateDebut TEXT,
    dateFin TEXT,
    FOREIGN KEY (idvehicule) REFERENCES vehicule (id),
    FOREIGN KEY (idstatutEntretien) REFERENCES statutEntretien (id)
);

DROP TABLE IF EXISTS historiqueStatut;
CREATE TABLE historiqueStatut(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    identretien INTEGER NOT NULL,
    idancienstatut INTEGER,
    idnouveaustatut INTEGER NOT NULL,
    idutilisateur INTEGER NOT NULL,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (identretien) REFERENCES entretienVehicule(id),
    FOREIGN KEY (idancienstatut) REFERENCES statutEntretien(id),
    FOREIGN KEY (idnouveaustatut) REFERENCES statutEntretien(id),
    FOREIGN KEY (idutilisateur) REFERENCES users(id)
);

DROP TABLE IF EXISTS AuditLog;

CREATE TABLE AuditLog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NULL,
    action TEXT NOT NULL,
    entity_type TEXT NULL,
    entity_id INTEGER NULL,
    details TEXT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

DROP TABLE IF EXISTS UserPreference;

CREATE TABLE UserPreference (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    language TEXT NOT NULL DEFAULT 'fr',
    notifications_enabled INTEGER NOT NULL DEFAULT 1 CHECK (notifications_enabled IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- Tables pour les pièces auto et commandes
DROP TABLE IF EXISTS categorie_piece;

CREATE TABLE categorie_piece (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

DROP TABLE IF EXISTS piece;

CREATE TABLE piece (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL,
    description TEXT,
    categorie_id INTEGER,
    prix_unitaire INTEGER NOT NULL DEFAULT 0 CHECK (prix_unitaire >= 0), -- en Ariary
    marque TEXT,
    compatible_vehicules TEXT, -- JSON ou liste de modèles compatibles
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categorie_piece (id)
);

DROP TABLE IF EXISTS stock;

CREATE TABLE stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    piece_id INTEGER NOT NULL UNIQUE,
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite >= 0),
    seuil_alerte INTEGER NOT NULL DEFAULT 5,
    emplacement TEXT,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (piece_id) REFERENCES piece (id) ON DELETE CASCADE
);

DROP TABLE IF EXISTS commande;

CREATE TABLE commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    montant_total INTEGER NOT NULL DEFAULT 0 CHECK (montant_total >= 0), -- en Ariary
    statut TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('en_attente', 'confirmee', 'en_preparation', 'expediee', 'livree', 'annulee')),
    date_cmd TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_livraison_prevue TEXT,
    notes TEXT,
    FOREIGN KEY (client_id) REFERENCES users (id)
);

DROP TABLE IF EXISTS ligne_commande;

CREATE TABLE ligne_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    piece_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0), -- prix au moment de la commande
    FOREIGN KEY (commande_id) REFERENCES commande (id) ON DELETE CASCADE,
    FOREIGN KEY (piece_id) REFERENCES piece (id)
);
