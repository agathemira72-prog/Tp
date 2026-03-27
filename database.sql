CREATE DATABASE IF NOT EXISTS isesod_inscription_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE isesod_inscription_db;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    postnom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    sexe VARCHAR(20) NOT NULL,
    date_naissance DATE NOT NULL,
    faculte VARCHAR(150) NOT NULL,
    option_etude VARCHAR(150) DEFAULT NULL,
    telephone VARCHAR(50) DEFAULT NULL,
    dossier_complet VARCHAR(10) NOT NULL DEFAULT 'Non',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO etudiants (nom, postnom, prenom, sexe, date_naissance, faculte, option_etude, telephone, dossier_complet) VALUES
('Kabasele', 'Ilunga', 'Sarah', 'Feminin', '2003-02-10', 'Sciences Informatiques', 'Genie Logiciel', '0990000001', 'Oui'),
('Kasongo', 'Mutombo', 'David', 'Masculin', '2002-05-21', 'Economie', 'Gestion Financiere', '0990000002', 'Non');
