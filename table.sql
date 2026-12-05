create DATABASE livraison;
use livraison;

CREATE table liv_livreurs(
    idlivreur int auto_increment PRIMARY key,
    nom VARCHAR(50),
    salaire double
);

CREATE table liv_vehicules(
    idvehicule int auto_increment PRIMARY key,
    nom VARCHAR(50)
);
create table liv_status(
    idstatus int auto_increment PRIMARY key,
    etat VARCHAR(10)
);

create table liv_zone(
    idzone int auto_increment PRIMARY key,
    lieu VARCHAR(50)
);

create table liv_colis(
    idcolis int auto_increment PRIMARY key,
    nom VARCHAR(50),
    prixKilo double
);

CREATE table liv_livraison(
    idlivraison int auto_increment PRIMARY key,
    idvehicule int,
    idlivreur int,
    zoneDepart int,
    zoneArrivee int,
    idcolis int,
    idstatus int,
    depart datetime,
    arrivee datetime,
    salaire double,
    coupRevient double,
    chiffreAffaire double,
    FOREIGN KEY(idvehicule) REFERENCES liv_vehicules(idvehicule),
    FOREIGN KEY(idstatus) REFERENCES liv_status(idstatus),
    FOREIGN KEY(zoneArrivee) REFERENCES liv_zone(idzone),
    FOREIGN KEY(zoneDepart) REFERENCES liv_zone(idzone),
    FOREIGN KEY(idlivreur) REFERENCES liv_livreurs(idlivreur)
);
