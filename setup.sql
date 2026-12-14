-- setup.sql : raccourci (optionnel) pour les exos 4, 6 et 10
-- utilisation : mysql -u root -h 127.0.0.1 -P 3306 < setup.sql

-- exo 4 : création de la base (voir slide 33)
CREATE DATABASE IF NOT EXISTS db_persons;

-- exo 6 : sélection de la base puis création de la table (voir slide 34)
USE db_persons;
CREATE TABLE IF NOT EXISTS person (
    id     INT PRIMARY KEY,
    nom    VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- exo 10 : insertion de quelques lignes (voir slide 46)
INSERT IGNORE INTO person VALUES (1, 'JOHN',   'DOE',     15);
INSERT IGNORE INTO person VALUES (2, 'BOB',    'CARLTON',  9);
INSERT IGNORE INTO person VALUES (3, 'RAYANE', 'SMITH',   13);
INSERT IGNORE INTO person VALUES (4, 'ROSIE',  'WOOD',    14);
