PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

CREATE TABLE entretienVehicule_new (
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

INSERT INTO entretienVehicule_new (
    id, vehicule, id_user, id_gestionnaire, dateEntretien, typeEntretien, statutEntretien
)
SELECT id, vehicule, id_user, id_gestionnaire, dateEntretien, typeEntretien, statutEntretien
FROM entretienVehicule;

DROP TABLE entretienVehicule;
ALTER TABLE entretienVehicule_new RENAME TO entretienVehicule;

COMMIT;

PRAGMA foreign_keys = ON;
