DROP TABLE IF EXISTS evenement CASCADE;
DROP TABLE IF EXISTS groupe_utilisateur CASCADE;
DROP TABLE IF EXISTS groupe_poi CASCADE;
DROP TABLE IF EXISTS groupe CASCADE;
DROP TABLE IF EXISTS point_interet CASCADE;
DROP TABLE IF EXISTS categorie CASCADE;
DROP TABLE IF EXISTS utilisateur CASCADE;


-- 1. Table utilisateur
CREATE TABLE utilisateur (
    id_utilisateur SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(25),
    roles VARCHAR(30) DEFAULT 'utilisateur',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table categorie
CREATE TABLE categorie (
    id_categorie SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    id_utilisateur INT NOT NULL,
    CONSTRAINT fk_categorie_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- 3. Table point_interet
CREATE TABLE point_interet (
    id_poi SERIAL PRIMARY KEY,
    id_createur INT NOT NULL,
    id_categorie INT,
    nom VARCHAR(150) NOT NULL,
    descriptif VARCHAR(255),
    adresse VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    longitude DECIMAL(9,6) NOT NULL,
    latitude DECIMAL(9,6) NOT NULL,
    date_debut TIMESTAMP NULL,
    date_fin TIMESTAMP NULL,
    visibilite VARCHAR(10) NOT NULL DEFAULT 'prive' CHECK (visibilite IN ('prive', 'partage', 'public')),
    CONSTRAINT fk_poi_createur
        FOREIGN KEY (id_createur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_poi_categorie
        FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie) ON DELETE SET NULL
);

-- 4. Table groupe
CREATE TABLE groupe (
    id_groupe SERIAL PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    description VARCHAR(255),
    id_createur INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_groupe_createur
        FOREIGN KEY (id_createur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- 5. Table d'association groupe_poi
CREATE TABLE groupe_poi (
    id_groupe INT NOT NULL,
    id_poi INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_groupe, id_poi),
    CONSTRAINT fk_gpoi_groupe
        FOREIGN KEY (id_groupe) REFERENCES groupe(id_groupe) ON DELETE CASCADE,
    CONSTRAINT fk_gpoi_poi
        FOREIGN KEY (id_poi) REFERENCES point_interet(id_poi) ON DELETE CASCADE
);

-- 6. Table d'association groupe_utilisateur
CREATE TABLE groupe_utilisateur (
    id_groupe INT NOT NULL,
    id_utilisateur INT NOT NULL,
    role_groupe VARCHAR(30) DEFAULT 'membre',
    date_adhesion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_groupe, id_utilisateur),
    CONSTRAINT fk_guser_groupe
        FOREIGN KEY (id_groupe) REFERENCES groupe(id_groupe) ON DELETE CASCADE,
    CONSTRAINT fk_guser_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
);

-- 7. Table evenement
CREATE TABLE evenement (
    id_evenement SERIAL PRIMARY KEY,
    id_poi INT NOT NULL,
    id_utilisateur INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    date_debut TIMESTAMP NOT NULL,
    date_fin TIMESTAMP NULL,
    visibilite VARCHAR(10) NOT NULL DEFAULT 'prive' CHECK (visibilite IN ('prive', 'partage', 'public')),
    note_perso VARCHAR(255),
    priorite INT DEFAULT 0,
    statut BOOLEAN DEFAULT FALSE,
    CONSTRAINT fk_evenement_poi
        FOREIGN KEY (id_poi) REFERENCES point_interet(id_poi) ON DELETE CASCADE,
    CONSTRAINT fk_evenement_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
);