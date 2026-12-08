PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO role (id, nom) VALUES
    (1, 'ADMIN'),
    (2, 'CLIENT'),
    (3, 'GESTIONNAIRE');

-- Tous les comptes de démonstration utilisent le mot de passe : password123.
INSERT INTO users (id, nom, prenom, email, password_hash, idrole, telephone) VALUES
    (1, 'Rakoto',  'Jean',    'admin@test.mg',        '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 1, '0341234567'),
    (2, 'Rabe',    'Marie',   'marie@test.mg',        '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0332345678'),
    (3, 'Randria', 'Paul',    'paul@test.mg',         '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0323456789'),
    (4, 'Rasoa',   'Julie',   'julie@test.mg',        '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 2, '0344567890'),
    (5, 'Andria',  'Marc',    'marc@test.mg',         '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 3, '0335678901'),
    (6, 'Ravelo',  'Sophie',  'sophie@test.mg',       '$2y$10$c1aGL7.KZs.VX5EfI44yAemUpQ7TxbD9wV.4wm19y2P6/FLbk8Dl2', 3, '0346789012');

INSERT INTO app_settings (setting_key, setting_value) VALUES
    ('pagination_page_size', '2');

INSERT INTO categorie (id, libelle) VALUES
    (1, 'Berline'),
    (2, 'SUV'),
    (3, 'Utilitaire'),
    (4, 'Citadine'),
    (5, '4x4');

INSERT INTO marque (id, libelle) VALUES
    (1, 'Toyota'),
    (2, 'Renault'),
    (3, 'Peugeot'),
    (4, 'Citroën'),
    (5, 'Ford'),
    (6, 'Mercedes');

INSERT INTO statutEntretien (id, libelle) VALUES
    (1, 'En attente'),
    (2, 'En cours'),
    (3, 'Terminé'),
    (4, 'Annulé');

INSERT INTO typeEntretien (id, libelle, description, temps_estimation) VALUES
    (1, 'Vidange',           'Vidange moteur + remplacement du filtre à huile',       '1h'),
    (2, 'Révision 10 000 km','Contrôle complet véhicule (freins, filtres, niveaux)',  '2h'),
    (3, 'Révision 30 000 km','Révision majeure avec changement bougies et filtres',   '3h30'),
    (4, 'Contrôle technique','Contrôle réglementaire du véhicule',                    '2h'),
    (5, 'Pneumatiques',      'Changement ou permutation des pneus',                   '1h'),
    (6, 'Freinage',          'Contrôle et remplacement des plaquettes/disques',       '1h30'),
    (7, 'Climatisation',     'Recharge gaz + contrôle du système de climatisation',  '1h');

INSERT INTO vehicule (id, nom, categorie, marque, id_proprietaire) VALUES
    (1, 'Toyota Corolla 2020',    1, 1, 2),
    (2, 'Renault Clio 2019',      4, 2, 2),
    (3, 'Peugeot 3008 2021',      2, 3, 3),
    (4, 'Ford Ranger 2018',       5, 5, 3),
    (5, 'Mercedes Classe C 2022', 1, 6, 4),
    (6, 'Citroën Berlingo 2017',  3, 4, 4),
    (7, 'Toyota RAV4 2023',       2, 1, 4);

INSERT INTO entretienVehicule (id, vehicule, id_user, id_gestionnaire, dateEntretien, typeEntretien, statutEntretien) VALUES
    (1,  1, 2, 5, '2026-12-10', 1, 1),
    (2,  2, 2, 5, '2026-12-12', 2, 2),
    (3,  2, 3, 6, '2026-12-05', 4, 3),
    (4,  3, 3, 6, '2026-12-15', 3, 1),
    (5,  5, 4, 5, '2026-12-08', 6, 2),
    (6,  6, 4, 6, '2026-11-28', 5, 3),
    (7,  7, 4, 5, '2026-12-20', 7, 1),
    (8,  1, 2, 6, '2026-11-15', 3, 3),
    (9,  2, 2, 5, '2026-12-22', 1, 1),
    (10, 3, 3, 6, '2026-12-01', 2, 4);

INSERT INTO entretienVehiculeHistorique (id, idvehicule, idstatutEntretien, dateDebut, dateFin) VALUES
    (1,  1, 1, '2026-12-01 09:00:00', NULL),
    (2,  2, 1, '2026-12-02 10:30:00', '2026-12-02 11:00:00'),
    (3,  2, 2, '2026-12-02 11:00:00', NULL),
    (4,  3, 1, '2026-12-03 08:00:00', '2026-12-03 08:15:00'),
    (5,  3, 2, '2026-12-03 08:15:00', '2026-12-03 12:00:00'),
    (6,  3, 3, '2026-12-03 12:00:00', NULL),
    (7,  4, 1, '2026-12-04 14:00:00', NULL),
    (8,  5, 1, '2026-12-05 09:30:00', '2026-12-05 10:00:00'),
    (9,  5, 2, '2026-12-05 10:00:00', NULL),
    (10, 6, 1, '2026-11-25 08:00:00', '2026-11-25 08:30:00'),
    (11, 6, 2, '2026-11-25 08:30:00', '2026-11-25 11:00:00'),
    (12, 6, 3, '2026-11-25 11:00:00', NULL),
    (13, 7, 1, '2026-12-06 16:00:00', NULL),
    (14, 1, 1, '2026-11-10 09:00:00', '2026-11-10 09:30:00'),
    (15, 1, 2, '2026-11-10 09:30:00', '2026-11-10 13:00:00'),
    (16, 1, 3, '2026-11-10 13:00:00', NULL),
    (17, 2, 1, '2026-12-07 11:00:00', NULL),
    (18, 3, 1, '2026-11-28 10:00:00', '2026-11-28 10:30:00'),
    (19, 3, 4, '2026-11-28 10:30:00', NULL);

COMMIT;