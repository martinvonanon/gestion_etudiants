-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_etudiants;
USE gestion_etudiants;

-- =========================
-- TABLE FILIERES
-- =========================
CREATE TABLE IF NOT EXISTS filieres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- =========================
-- TABLE ETUDIANTS
-- =========================
CREATE TABLE IF NOT EXISTS etudiants (
    matricule INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    id_filiere INT NOT NULL,

    CONSTRAINT fk_filiere
    FOREIGN KEY (id_filiere)
    REFERENCES filieres(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

) ENGINE=InnoDB;

-- =========================
-- INSERTION DES FILIERES
-- =========================
INSERT INTO filieres (nom) VALUES
('Informatique'),
('Gestion'),
('Réseaux');

-- =========================
-- INSERTION DES ETUDIANTS
-- =========================
INSERT INTO etudiants (nom, prenom, id_filiere) VALUES
('Kossi', 'Jean', 1),
('Mensah', 'Paul', 2),
('Amadou', 'Fatou', 3);