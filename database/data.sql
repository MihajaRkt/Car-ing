DELETE FROM categorie;
DELETE FROM marque;
DELETE FROM statutEntretien;
DELETE FROM typeEntretien;
DELETE FROM role;
DELETE FROM users;


INSERT INTO categorie(libelle) VALUES
('4 roues'),
('2 roues');

INSERT INTO marque(libelle) VALUES
('TOYOTA'),
('Volswagen');

insert into statutEntretien(libelle) VALUES 
('PLANIFIEE'),
('EN COURS'),
('TERMINEE'),
('ANNULE'),

insert into typeEntretien(libelle) VALUES
('Revision moteur'),
('Vidange'),
('Freinage'),
('Pneumatique'),
('Diagnostic');


INSERT INTO role(nom) VALUES
("Admin"),
("Client"),
("Gestionnaire");

INSERT INTO users(nom, prenom, email, password_hash, telephone, idrole) VALUES
('RAKOTO', 'Jean', 'rakoto@gmail.com', '$2y$10$knjBMsPpMgcYiLe4wjZlouBpNpDC00.WH3Tu6PmxgLhVfD9pY7cSS', '034 02 153 48', (select id from role where nom='Admin')),
('RABE', 'Zaka', 'rabe@gmail.com', '$2y$10$knjBMsPpMgcYiLe4wjZlouBpNpDC00.WH3Tu6PmxgLhVfD9pY7cSS', '033 01 254 15', (select id from role where nom='Gestionnaire')),
('RASOLO', 'Aina', 'rasolo@gmail.com', '$2y$10$knjBMsPpMgcYiLe4wjZlouBpNpDC00.WH3Tu6PmxgLhVfD9pY7cSS', '033 01 254 15', (select id from role where nom='Client'));

