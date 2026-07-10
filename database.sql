

CREATE DATABASE IF NOT EXISTS garage_reparations
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE garage_reparations;


CREATE TABLE IF NOT EXISTS reparations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plaque_immatriculation VARCHAR(20) NOT NULL,
    nom_client VARCHAR(100) NOT NULL,
    heures_travail INT NOT NULL,
    type_intervention ENUM('DIAGNOSTIC', 'MECANIQUE', 'CARROSSERIE') NOT NULL,
    statut ENUM('EN_ATTENTE', 'TERMINEE') NOT NULL DEFAULT 'EN_ATTENTE'
);


INSERT INTO reparations (plaque_immatriculation, nom_client, heures_travail, type_intervention, statut) VALUES
('DK-1234-AA', 'Moussa Diop',    3, 'MECANIQUE',   'TERMINEE'),
('DK-5678-BB', 'Fatou Ndiaye',   2, 'DIAGNOSTIC',  'TERMINEE'),
('DK-4321-DD', 'Aminata Sarr',   4, 'MECANIQUE',   'TERMINEE'),
('DK-9012-CC', 'Ibrahima Fall',  5, 'CARROSSERIE', 'EN_ATTENTE'),
('DK-3344-EE', 'Cheikh Ba',      1, 'DIAGNOSTIC',  'EN_ATTENTE');
