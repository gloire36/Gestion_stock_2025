-- 🔄 Recréation de la base
DROP DATABASE IF EXISTS Gestion_Stock_Corrigee;
CREATE DATABASE Gestion_Stock_Corrigee;
USE Gestion_Stock_Corrigee;

-- 👤 Utilisateurs
CREATE TABLE Utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    mot_de_passe VARCHAR(255),
    role ENUM('Agent', 'Gestionnaire', 'Admin') NOT NULL
);

-- 📦 Stock
CREATE TABLE Stock (
    id_stock INT AUTO_INCREMENT PRIMARY KEY,
    seuil_min INT NOT NULL,
    seuil_max INT NOT NULL
);

-- 🚚 Fournisseur
CREATE TABLE Fournisseur (
    id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    contact VARCHAR(100) NOT NULL,
    delai_livraison INT NOT NULL
);

-- 🗂️ Catégories
CREATE TABLE Categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT
);

-- 📦 Articles
CREATE TABLE Article (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    reference VARCHAR(100) UNIQUE NOT NULL,
    quantite INT NOT NULL,
    date_expiration DATE,
    etat ENUM('Neuf', 'Défectueux', 'Périmé') NOT NULL,
    id_stock INT NOT NULL,
    id_fournisseur INT NOT NULL,
    id_categorie INT,
    FOREIGN KEY (id_stock) REFERENCES Stock(id_stock) ON DELETE CASCADE,
    FOREIGN KEY (id_fournisseur) REFERENCES Fournisseur(id_fournisseur) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES Categorie(id_categorie) ON DELETE SET NULL
);

-- 📑 Commandes
CREATE TABLE Commande (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('En attente', 'Validée', 'Livrée') NOT NULL,
    id_fournisseur INT NOT NULL,
    FOREIGN KEY (id_fournisseur) REFERENCES Fournisseur(id_fournisseur) ON DELETE CASCADE
);

-- 🔄 Commandes-Articles
CREATE TABLE Commande_Article (
    id_commande INT,
    id_article INT,
    quantite INT NOT NULL,
    PRIMARY KEY (id_commande, id_article),
    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande) ON DELETE CASCADE,
    FOREIGN KEY (id_article) REFERENCES Article(id_article) ON DELETE CASCADE
);

-- 🔔 Notifications
CREATE TABLE Notification (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    cause ENUM('Seuil', 'Périmé', 'Défectueux') NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_fournisseur INT NOT NULL,
    id_article INT,
    FOREIGN KEY (id_fournisseur) REFERENCES Fournisseur(id_fournisseur) ON DELETE CASCADE,
    FOREIGN KEY (id_article) REFERENCES Article(id_article) ON DELETE CASCADE
);

-- 👷 Agents d'entrepôt
CREATE TABLE Agent_Entrepot (
    id_agent INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    identifiant VARCHAR(100) UNIQUE NOT NULL
);

-- 🔁 Mouvements de stock
CREATE TABLE Mouvement_Stock (
    id_mouvement INT AUTO_INCREMENT PRIMARY KEY,
    id_article INT NOT NULL,
    type_mouvement ENUM('Entrée', 'Sortie') NOT NULL,
    quantite INT NOT NULL,
    date_mouvement DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_agent INT NOT NULL,
    FOREIGN KEY (id_article) REFERENCES Article(id_article) ON DELETE CASCADE,
    FOREIGN KEY (id_agent) REFERENCES Agent_Entrepot(id_agent) ON DELETE CASCADE
);

-- ❌ Produits défectueux
CREATE TABLE Produit_Defectueux (
    id_defectueux INT AUTO_INCREMENT PRIMARY KEY,
    id_article INT,
    date_detection DATE,
    description TEXT,
    FOREIGN KEY (id_article) REFERENCES Article(id_article)
);

-- 🧯 Produits périmés
CREATE TABLE Produit_Perime (
    id_perime INT AUTO_INCREMENT PRIMARY KEY,
    id_article INT,
    date_peremption DATE,
    FOREIGN KEY (id_article) REFERENCES Article(id_article)
);
