-- Seed data for Car-ing application
-- 1. Rôles (4 rôles)
INSERT INTO role (id, nom) VALUES
    (1, 'ADMIN'),
    (2, 'CLIENT'),
    (3, 'GESTIONNAIRE');

-- 2. Utilisateurs (mot de passe : "password123")
-- Hash généré avec password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (id, nom, prenom, email, email_verified_at, new_email, new_email_token_hash, new_email_token_expires_at, password_hash, idrole, telephone) VALUES
    (1, 'Rakoto',  'Jean',    'admin@test.mg',        strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 1, '0341234567'),
    (2, 'Rabe',    'Marie',   'marie@test.mg',        strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0332345678'),
    (3, 'Randria', 'Paul',    'paul@test.mg',         strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0323456789'),
    (4, 'Rasoa',   'Julie',   'julie@test.mg',        strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0344567890'),
    (5, 'Andria',  'Marc',    'marc@test.mg',         strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 3, '0335678901'),
    (6, 'Ravelo',  'Sophie',  'sophie@test.mg',       strftime('%s','now'), NULL, NULL, NULL, '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 3, '0346789012');

-- 3. Tentatives de connexion
INSERT INTO login_attempts (email, failed_attempts, locked_until) VALUES
    ('marie@test.mg', 2, NULL),
    ('paul@test.mg',  3, 1700000000);

INSERT INTO app_settings (setting_key, setting_value) VALUES
    ('pagination_page_size', '5'),
    ('auth_expires_at', '900');


-- 11. Préférences utilisateur (par défaut : français, notifications activées)
INSERT INTO UserPreference (user_id, language, notifications_enabled) VALUES
    (1, 'fr', 1),
    (2, 'fr', 1),
    (3, 'fr', 1),
    (4, 'fr', 1),
    (5, 'fr', 1),
    (6, 'fr', 1);


-- 4. Catégories de véhicules
INSERT INTO categorie (id, libelle) VALUES
    (1, 'Berline'),
    (2, 'SUV'),
    (3, 'Utilitaire'),
    (4, 'Citadine'),
    (5, '4x4');

-- 5. Marques
INSERT INTO marque (id, libelle) VALUES
    (1, 'Toyota'),
    (2, 'Renault'),
    (3, 'Peugeot'),
    (4, 'Citroën'),
    (5, 'Ford'),
    (6, 'Mercedes');

-- 6. Statuts d'entretien
INSERT INTO statutEntretien (id, libelle) VALUES
    (1, 'En attente'),
    (2, 'En cours'),
    (3, 'Terminé'),
    (4, 'Annulé');

-- 7. Types d'entretien (tarifs estimatifs en MGA)
INSERT INTO typeEntretien (id, libelle, description, temps_estimation, prix) VALUES
    (1, 'Vidange',          'Vidange moteur + remplacement du filtre à huile',        '1h',   150000),
    (2, 'Révision 10 000 km','Contrôle complet véhicule (freins, filtres, niveaux)',  '2h',   250000),
    (3, 'Révision 30 000 km','Révision majeure avec changement bougies et filtres',    '3h30', 450000),
    (4, 'Contrôle technique','Contrôle réglementaire du véhicule',                     '2h',    80000),
    (5, 'Pneumatiques',     'Changement ou permutation des pneus',                    '1h',   350000),
    (6, 'Freinage',         'Contrôle et remplacement des plaquettes/disques',         '1h30', 300000),
    (7, 'Climatisation',    'Recharge gaz + contrôle du système de climatisation',     '1h',   180000);

-- 8. Véhicules (avec matricule Madagascar)
INSERT INTO vehicule (id, nom, matricule, categorie, marque, id_proprietaire, etat) VALUES
    (1, 'Toyota Corolla 2020',   '1234 TAA', 1, 1, 2, 'actif'),
    (2, 'Renault Clio 2019',     '5678 AB',  4, 2, 2, 'actif'),
    (3, 'Peugeot 3008 2021',     '9012 TAB', 2, 3, 3, 'actif'),
    (4, 'Ford Ranger 2018',      '3456 MA',  5, 5, 3, 'actif'),
    (5, 'Mercedes Classe C 2022','7890 FA',  1, 6, 4, 'actif'),
    (6, 'Citroën Berlingo 2017', '2468 UA',  3, 4, 4, 'actif'),
    (7, 'Toyota RAV4 2023',      '1357 TAC', 2, 1, 4, 'actif');

-- 9. Entretiens
INSERT INTO entretienVehicule (id, vehicule, id_user, id_gestionnaire, dateEntretien, typeEntretien, statutEntretien) VALUES
    (1, 1, 2, 5, '2026-12-10', 1, 1),
    (2, 2, 2, 5, '2026-12-12', 2, 2),
    (3, 3, 3, 6, '2026-12-05', 4, 3),
    (4, 4, 4, 6, '2026-12-15', 3, 1),
    (5, 5, 3, 5, '2026-12-08', 6, 2),
    (6, 6, 4, 6, '2026-11-28', 5, 3),
    (7, 7, 2, 5, '2026-12-20', 7, 1),
    (8, 1, 2, 6, '2026-11-15', 3, 3),
    (9, 2, 3, 5, '2026-12-22', 1, 1),
    (10, 3, 4, 6, '2026-12-01', 2, 4);

-- Paiements des entretiens déjà terminés
INSERT INTO paiement (id_entretien, montant, devise, statut, date_paiement)
SELECT ev.id, t.prix, 'MGA', 'paye', COALESCE(ev.dateEntretien, CURRENT_TIMESTAMP)
FROM entretienVehicule ev
JOIN typeEntretien t ON t.id = ev.typeEntretien
JOIN statutEntretien s ON s.id = ev.statutEntretien
WHERE s.libelle = 'Terminé' AND t.prix > 0;

-- 10. Historique des changements de statut
INSERT INTO entretienVehiculeHistorique (id, idvehicule, idstatutEntretien, dateDebut, dateFin) VALUES
    -- Entretien 1 (véhicule 1) : En attente
    (1,  1, 1, '2026-12-01 09:00:00', NULL),
    -- Entretien 2 (véhicule 2) : En attente -> En cours
    (2,  2, 1, '2026-12-02 10:30:00', '2026-12-02 11:00:00'),
    (3,  2, 2, '2026-12-02 11:00:00', NULL),
    -- Entretien 3 (véhicule 3) : En attente -> En cours -> Terminé
    (4,  3, 1, '2026-12-03 08:00:00', '2026-12-03 08:15:00'),
    (5,  3, 2, '2026-12-03 08:15:00', '2026-12-03 12:00:00'),
    (6,  3, 3, '2026-12-03 12:00:00', NULL),
    -- Entretien 4 (véhicule 4) : En attente
    (7,  4, 1, '2026-12-04 14:00:00', NULL),
    -- Entretien 5 (véhicule 5) : En attente -> En cours
    (8,  5, 1, '2026-12-05 09:30:00', '2026-12-05 10:00:00'),
    (9,  5, 2, '2026-12-05 10:00:00', NULL),
    -- Entretien 6 (véhicule 6) : En attente -> En cours -> Terminé
    (10, 6, 1, '2026-11-25 08:00:00', '2026-11-25 08:30:00'),
    (11, 6, 2, '2026-11-25 08:30:00', '2026-11-25 11:00:00'),
    (12, 6, 3, '2026-11-25 11:00:00', NULL),
    -- Entretien 7 (véhicule 7) : En attente
    (13, 7, 1, '2026-12-06 16:00:00', NULL),
    -- Entretien 8 (véhicule 1) : En attente -> En cours -> Terminé
    (14, 1, 1, '2026-11-10 09:00:00', '2026-11-10 09:30:00'),
    (15, 1, 2, '2026-11-10 09:30:00', '2026-11-10 13:00:00'),
    (16, 1, 3, '2026-11-10 13:00:00', NULL),
    -- Entretien 9 (véhicule 2) : En attente
    (17, 2, 1, '2026-12-07 11:00:00', NULL),
    -- Entretien 10 (véhicule 3) : En attente -> Annulé
    (18, 3, 1, '2026-11-28 10:00:00', '2026-11-28 10:30:00'),
    (19, 3, 4, '2026-11-28 10:30:00', NULL);

-- 11. Historique détaillé des transitions (utilisé par l'application)
INSERT INTO historiqueStatut (identretien, idancienstatut, idnouveaustatut, idutilisateur, date) VALUES
    (2, 1, 2, 5, '2026-12-02 11:00:00'),
    (3, 1, 2, 6, '2026-12-03 08:15:00'),
    (3, 2, 3, 6, '2026-12-03 12:00:00'),
    (5, 1, 2, 5, '2026-12-05 10:00:00'),
    (6, 1, 2, 6, '2026-11-25 08:30:00'),
    (6, 2, 3, 6, '2026-11-25 11:00:00'),
    (8, 1, 2, 5, '2026-11-10 09:30:00'),
    (8, 2, 3, 5, '2026-11-10 13:00:00'),
    (10, 1, 4, 6, '2026-11-28 10:30:00');
