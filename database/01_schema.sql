SET NAMES utf8mb4;

CREATE TABLE types_activite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    date_seance DATE NOT NULL,
    heure TIME NOT NULL,
    duree INT NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    age_minimum INT NOT NULL DEFAULT 0,
    equipement VARCHAR(255) NOT NULL,
    visuel VARCHAR(20) NOT NULL DEFAULT '✨',
    type_id INT NOT NULL,
    FOREIGN KEY (type_id) REFERENCES types_activite(id)
);

CREATE TABLE seance_tag (
    seance_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (seance_id, tag_id),
    FOREIGN KEY (seance_id) REFERENCES seances(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('visiteur', 'admin') NOT NULL DEFAULT 'visiteur',
    actif TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('confirmee', 'annulee', 'annulee_meteo', 'terminee') NOT NULL DEFAULT 'confirmee',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE reservation_seance (
    reservation_id INT NOT NULL,
    seance_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (reservation_id, seance_id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (seance_id) REFERENCES seances(id)
);
