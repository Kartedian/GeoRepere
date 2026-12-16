CREATE DATABASE IF NOT EXISTS gestion_poi;
USE gestion_poi;

-- 1. Table UTILISATEUR
CREATE TABLE UTILISATEUR (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    mail VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(25),
    role VARCHAR(30) DEFAULT 'utilisateur',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table CATEGORIE
CREATE TABLE CATEGORIE (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    id_utilisateur INT NOT NULL,
    CONSTRAINT fk_categorie_utilisateur 
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
);

-- 3. Table POINT_INTERET
CREATE TABLE POINT_INTERET (
    id_poi INT AUTO_INCREMENT PRIMARY KEY,
    id_createur INT NOT NULL,
    id_categorie INT,
    nom VARCHAR(150) NOT NULL,
    descriptif TEXT,
    adresse VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    longitude DECIMAL(9,6) NOT NULL,
    latitude DECIMAL(9,6) NOT NULL,
    date_debut TIMESTAMP NULL,
    date_fin TIMESTAMP NULL,
    CONSTRAINT fk_poi_createur 
        FOREIGN KEY (id_createur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_poi_categorie 
        FOREIGN KEY (id_categorie) REFERENCES CATEGORIE(id_categorie) ON DELETE SET NULL
);

-- 4. Table GROUPE
CREATE TABLE GROUPE (
    id_groupe INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    description VARCHAR(255),
    id_createur INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_groupe_createur 
        FOREIGN KEY (id_createur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
);

-- 5. Table d'association GROUPE_POI
CREATE TABLE GROUPE_POI (
    id_groupe INT NOT NULL,
    id_poi INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_groupe, id_poi),
    CONSTRAINT fk_gpoi_groupe 
        FOREIGN KEY (id_groupe) REFERENCES GROUPE(id_groupe) ON DELETE CASCADE,
    CONSTRAINT fk_gpoi_poi 
        FOREIGN KEY (id_poi) REFERENCES POINT_INTERET(id_poi) ON DELETE CASCADE
);

-- 6. Table d'association GROUPE_UTILISATEUR
CREATE TABLE GROUPE_UTILISATEUR (
    id_groupe INT NOT NULL,
    id_utilisateur INT NOT NULL,
    role_groupe VARCHAR(30) DEFAULT 'membre',
    date_adhesion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_groupe, id_utilisateur),
    CONSTRAINT fk_guser_groupe 
        FOREIGN KEY (id_groupe) REFERENCES GROUPE(id_groupe) ON DELETE CASCADE,
    CONSTRAINT fk_guser_utilisateur 
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
);

-- 7. Table EVENEMENT
CREATE TABLE EVENEMENT (
    id_evenement INT AUTO_INCREMENT PRIMARY KEY,
    id_poi INT NOT NULL,
    id_utilisateur INT NOT NULL, -- Ajouté (voir note ci-dessous)
    titre VARCHAR(255) NOT NULL,
    date_debut TIMESTAMP NOT NULL,
    date_fin TIMESTAMP NULL,
    note_perso VARCHAR(255),
    priorite INT DEFAULT 0,
    statut BOOLEAN DEFAULT FALSE,
    CONSTRAINT fk_evenement_poi 
        FOREIGN KEY (id_poi) REFERENCES POINT_INTERET(id_poi) ON DELETE CASCADE,
    CONSTRAINT fk_evenement_utilisateur 
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur) ON DELETE CASCADE
);