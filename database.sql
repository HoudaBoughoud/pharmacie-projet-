-- Importer dans une base MySQL/MariaDB vide déjà sélectionnée.
-- 1. Table UTILISATEUR
CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT ck_role
        CHECK (role IN ('administrateur', 'pharmacien'))
) ENGINE=InnoDB;

-- 2. Table CATEGORIE
CREATE TABLE categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Table FOURNISSEUR
CREATE TABLE fournisseur (
    id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    telephone VARCHAR(20),
    email VARCHAR(150)
) ENGINE=InnoDB;

-- 4. Table SERVICE
CREATE TABLE service (
    id_service INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 5. Table MEDICAMENT
CREATE TABLE medicament (
    id_medicament INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    dosage VARCHAR(50),
    prix DECIMAL(8,2) NOT NULL CHECK (prix >= 0),
    date_peremption DATE NOT NULL,
    quantite_stock INT NOT NULL DEFAULT 0
        CHECK (quantite_stock >= 0),
    seuil_alerte INT NOT NULL DEFAULT 10
        CHECK (seuil_alerte >= 0),
    actif TINYINT(1) NOT NULL DEFAULT 1,
    id_categorie INT NOT NULL,
    id_fournisseur INT NOT NULL,

    CONSTRAINT fk_medicament_categorie
        FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie),

    CONSTRAINT fk_medicament_fournisseur
        FOREIGN KEY (id_fournisseur)
        REFERENCES fournisseur(id_fournisseur)
) ENGINE=InnoDB;

-- 6. Table MOUVEMENT_STOCK
CREATE TABLE mouvement_stock (
    id_mouvement INT AUTO_INCREMENT PRIMARY KEY,
    type_mouvement VARCHAR(10) NOT NULL,
    quantite INT NOT NULL CHECK (quantite > 0),
    date_mouvement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_medicament INT NOT NULL,
    id_utilisateur INT NOT NULL,
    id_service INT NULL,
    id_fournisseur INT NULL,

    CONSTRAINT ck_type_mouvement
        CHECK (type_mouvement IN ('entree', 'sortie')),

    CONSTRAINT fk_mouvement_medicament
        FOREIGN KEY (id_medicament)
        REFERENCES medicament(id_medicament),

    CONSTRAINT fk_mouvement_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur),

    CONSTRAINT fk_mouvement_fournisseur FOREIGN KEY (id_fournisseur) REFERENCES fournisseur(id_fournisseur),
    CONSTRAINT fk_mouvement_service
        FOREIGN KEY (id_service)
        REFERENCES service(id_service)
) ENGINE=InnoDB;
CREATE TABLE historique_suppression (
    id_suppression INT AUTO_INCREMENT PRIMARY KEY,
    id_medicament INT NULL,
    nom_medicament VARCHAR(150) NOT NULL,
    dosage VARCHAR(50) NULL,
    prix DECIMAL(8,2) NULL,
    quantite_stock INT NULL,
    date_peremption DATE NULL,
    date_suppression DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_date_suppression (date_suppression)
) ENGINE=InnoDB;

CREATE OR REPLACE VIEW v_alertes AS
SELECT id_medicament, nom, quantite_stock, seuil_alerte, date_peremption,
       (quantite_stock <= seuil_alerte) AS stock_faible,
       (date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AS alerte_peremption
FROM medicament WHERE actif = 1 AND
 (quantite_stock <= seuil_alerte OR date_peremption <= DATE_ADD(CURDATE(), INTERVAL 30 DAY));
