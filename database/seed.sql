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

-- 12. Catégories de pièces auto
INSERT INTO categorie_piece (id, libelle) VALUES
    (1, 'Filtres'),
    (2, 'Freinage'),
    (3, 'Suspension'),
    (4, 'Moteur'),
    (5, 'Électricité'),
    (6, 'Carrosserie'),
    (7, 'Pneumatiques'),
    (8, 'Échappement');

-- 13. Pièces auto (catalogue)
INSERT INTO piece (id, reference, libelle, description, categorie_id, prix_unitaire, marque, compatible_vehicules) VALUES
    (1, 'FIL-001', 'Filtre à huile', 'Filtre à huile standard pour moteurs essence/diesel', 1, 15000, 'Bosch', '["Toyota Corolla", "Honda Civic", "Renault Clio"]'),
    (2, 'FIL-002', 'Filtre à air', 'Filtre à air haute performance', 1, 22000, 'Mann-Filter', '["Toyota Corolla", "Honda Civic", "Peugeot 208"]'),
    (3, 'FIL-003', 'Filtre à carburant', 'Filtre à carburant diesel', 1, 18000, 'Bosch', '["Renault Clio", "Peugeot 208", "Dacia Sandero"]'),
    (4, 'FRE-001', 'Plaquettes de frein avant', 'Plaquettes de frein avant céramique', 2, 45000, 'Brembo', '["Toyota Corolla", "Honda Civic"]'),
    (5, 'FRE-002', 'Plaquettes de frein arrière', 'Plaquettes de frein arrière organique', 2, 38000, 'Brembo', '["Toyota Corolla", "Honda Civic"]'),
    (6, 'FRE-003', 'Disque de frein avant', 'Disque de frein avant ventilé', 2, 85000, 'Bosch', '["Renault Clio", "Peugeot 208"]'),
    (7, 'SUS-001', 'Amortisseur avant', 'Amortisseur avant à gaz', 3, 120000, 'Monroe', '["Toyota Corolla", "Honda Civic"]'),
    (8, 'SUS-002', 'Rotule de direction', 'Rotule de direction renforcée', 3, 35000, 'Lemförder', '["Renault Clio", "Peugeot 208", "Dacia Sandero"]'),
    (9, 'MOT-001', 'Bougie d''allumage', 'Bougie d''allumage iridium', 4, 12000, 'NGK', '["Toyota Corolla", "Honda Civic", "Renault Clio"]'),
    (10, 'MOT-002', 'Courroie de distribution', 'Kit courroie de distribution avec galet', 4, 180000, 'Gates', '["Toyota Corolla", "Honda Civic"]'),
    (11, 'ELE-001', 'Batterie 60Ah', 'Batterie plomb-acide 60Ah', 5, 180000, 'Varta', '["Toyota Corolla", "Honda Civic", "Renault Clio", "Peugeot 208"]'),
    (12, 'ELE-002', 'Alternateur 90A', 'Alternateur 90 ampères', 5, 350000, 'Valeo', '["Toyota Corolla", "Honda Civic"]'),
    (13, 'CAR-001', 'Rétroviseur gauche', 'Rétroviseur gauche électrique dégivrant', 6, 95000, 'Valeo', '["Renault Clio", "Peugeot 208"]'),
    (14, 'CAR-002', 'Pare-chocs avant', 'Pare-chocs avant non peint', 6, 280000, 'Depo', '["Toyota Corolla"]'),
    (15, 'PNE-001', 'Pneu 195/65 R15', 'Pneu toutes saisons 195/65 R15', 7, 85000, 'Michelin', '["Toyota Corolla", "Honda Civic", "Renault Clio"]'),
    (16, 'ECH-001', 'Silencieux arrière', 'Silencieux arrière inox', 8, 150000, 'Walker', '["Peugeot 208", "Dacia Sandero"]');

-- 14. Stock des pièces
INSERT INTO stock (piece_id, quantite, seuil_alerte, emplacement) VALUES
    (1, 50, 10, 'A1-01'),
    (2, 30, 8, 'A1-02'),
    (3, 25, 5, 'A1-03'),
    (4, 20, 5, 'B2-01'),
    (5, 15, 5, 'B2-02'),
    (6, 10, 3, 'B2-03'),
    (7, 8, 2, 'C3-01'),
    (8, 12, 3, 'C3-02'),
    (9, 100, 20, 'A1-04'),
    (10, 5, 2, 'D4-01'),
    (11, 30, 5, 'E5-01'),
    (12, 3, 1, 'D4-02'),
    (13, 7, 2, 'F6-01'),
    (14, 2, 1, 'F6-02'),
    (15, 40, 10, 'G7-01'),
    (16, 6, 2, 'H8-01');

-- 15. Commandes d'exemple
INSERT INTO commande (id, client_id, montant_total, statut, date_cmd, date_livraison_prevue, notes) VALUES
    (1, 2, 128000, 'livree', '2026-11-15', '2026-11-20', 'Livraison à domicile'),
    (2, 3, 85000, 'expediee', '2026-11-28', '2026-12-05', ''),
    (3, 4, 270000, 'en_preparation', '2026-12-01', '2026-12-10', 'Urgent'),
    (4, 2, 180000, 'en_attente', '2026-12-05', NULL, ''),
    (5, 5, 350000, 'confirmee', '2026-12-03', '2026-12-12', 'Paiement à la livraison');

-- 16. Lignes de commande
INSERT INTO ligne_commande (commande_id, piece_id, quantite, prix_unitaire) VALUES
    (1, 1, 2, 15000),   -- 2x Filtre à huile
    (1, 2, 1, 22000),   -- 1x Filtre à air
    (1, 9, 4, 12000),   -- 4x Bougie d'allumage
    (2, 15, 1, 85000),  -- 1x Pneu
    (3, 4, 2, 45000),   -- 2x Plaquettes frein avant
    (3, 5, 2, 38000),   -- 2x Plaquettes frein arrière
    (3, 6, 1, 85000),   -- 1x Disque frein avant
    (4, 11, 1, 180000), -- 1x Batterie (mais montant 45000? correction nécessaire)
    (5, 12, 1, 350000); -- 1x Alternateur
