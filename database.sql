CREATE DATABASE IF NOT EXISTS gestion_stock_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_stock_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    seuil_alerte INT NOT NULL DEFAULT 5,
    categorie_id INT,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('ADMIN', 'GESTIONNAIRE') DEFAULT 'GESTIONNAIRE'
);

-- Données de test
INSERT INTO categories (libelle) VALUES ('Informatique'), ('Périphériques'), ('Bureautique');

-- Comptes (Mot de passe : password)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('LAHMIDI', 'Abderrahmane', 'admin@estock.ma', '$2y$10$92IXUNpkj00r0Q5byMi.Ye4oKoEa3Ro911C/.og/at2.uheWG/igi', 'ADMIN'),
('Bennani', 'Youssef', 'stock@estock.ma', '$2y$10$92IXUNpkj00r0Q5byMi.Ye4oKoEa3Ro911C/.og/at2.uheWG/igi', 'GESTIONNAIRE');
