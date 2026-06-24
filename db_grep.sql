-- Crétion de la base de donnée db_rep.sql
CREATE DATABASE db_grep CHARACTER SET 'utf8';
-- Choix de la base de donnée
USE db_grep; 
-- Création de table personne
CREATE TABLE IF NOT EXISTS personne (
    idp VARCHAR(100) NOT NULL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL, 
    prenom VARCHAR(255),
    email VARCHAR(255)
)ENGINE = INNODB;
-- Création de table numero
CREATE TABLE IF NOT EXISTS numero (
    idnum INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    personne VARCHAR(100) NOT NULL,
    FOREIGN KEY (personne) REFERENCES personne(idp) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = INNODB;