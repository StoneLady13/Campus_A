-- ============================================
-- BASE DE DONNEES : RESTAURANT MANAGEMENT
-- ============================================

CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS commande_fournisseur_items;
DROP TABLE IF EXISTS commandes_fournisseurs;
DROP TABLE IF EXISTS fournisseurs;
DROP TABLE IF EXISTS mouvements_stock;
DROP TABLE IF EXISTS plat_ingredient;
DROP TABLE IF EXISTS ingredients;
DROP TABLE IF EXISTS paiements;
DROP TABLE IF EXISTS factures;
DROP TABLE IF EXISTS commande_items;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS plats;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS tables_resto;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- UTILISATEURS (multi-roles)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('manager','serveur','cuisine','caissier','client') NOT NULL,
    telephone VARCHAR(20),
    actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLES DU RESTAURANT
-- ============================================
CREATE TABLE tables_resto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT UNIQUE NOT NULL,
    capacite INT NOT NULL DEFAULT 4,
    emplacement VARCHAR(100),
    statut ENUM('libre','occupee','reservee','hors_service') DEFAULT 'libre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- RESERVATIONS
-- ============================================
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NULL,
    nom_client VARCHAR(150) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150),
    table_id INT,
    date_reservation DATE NOT NULL,
    heure_reservation TIME NOT NULL,
    nb_personnes INT NOT NULL,
    statut ENUM('en_attente','confirmee','annulee','terminee') DEFAULT 'en_attente',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (table_id) REFERENCES tables_resto(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- CATEGORIES DU MENU
-- ============================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    ordre INT DEFAULT 0,
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ============================================
-- PLATS
-- ============================================
CREATE TABLE plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    disponible TINYINT(1) DEFAULT 1,
    temps_preparation INT DEFAULT 15,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- COMMANDES
-- ============================================
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_commande VARCHAR(20) UNIQUE NOT NULL,
    table_id INT,
    serveur_id INT,
    client_id INT NULL,
    type ENUM('sur_place','emporter','livraison') DEFAULT 'sur_place',
    statut ENUM('en_attente','en_preparation','prete','servie','payee','annulee') DEFAULT 'en_attente',
    sous_total DECIMAL(10,2) DEFAULT 0,
    tva DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES tables_resto(id) ON DELETE SET NULL,
    FOREIGN KEY (serveur_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- LIGNES DE COMMANDE
-- ============================================
CREATE TABLE commande_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    plat_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente','en_preparation','pret','servi') DEFAULT 'en_attente',
    notes TEXT,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (plat_id) REFERENCES plats(id)
) ENGINE=InnoDB;

-- ============================================
-- FACTURES
-- ============================================
CREATE TABLE factures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_facture VARCHAR(20) UNIQUE NOT NULL,
    commande_id INT NOT NULL,
    montant_ht DECIMAL(10,2) NOT NULL,
    montant_tva DECIMAL(10,2) NOT NULL,
    taux_tva DECIMAL(5,2) DEFAULT 10.00,
    remise DECIMAL(10,2) DEFAULT 0,
    montant_total DECIMAL(10,2) NOT NULL,
    caissier_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (commande_id) REFERENCES commandes(id),
    FOREIGN KEY (caissier_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- PAIEMENTS
-- ============================================
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    facture_id INT NOT NULL,
    mode ENUM('especes','carte','cheque','en_ligne') NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    reference VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (facture_id) REFERENCES factures(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- FOURNISSEURS
-- ============================================
CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    contact VARCHAR(150),
    telephone VARCHAR(20),
    email VARCHAR(150),
    adresse TEXT,
    actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- INGREDIENTS (Stock)
-- ============================================
CREATE TABLE ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    unite VARCHAR(20) NOT NULL DEFAULT 'kg',
    quantite_stock DECIMAL(10,2) DEFAULT 0,
    seuil_alerte DECIMAL(10,2) DEFAULT 5,
    prix_unitaire DECIMAL(10,2) DEFAULT 0,
    fournisseur_id INT,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- RECETTE : INGREDIENTS PAR PLAT
-- ============================================
CREATE TABLE plat_ingredient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plat_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    quantite DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (plat_id) REFERENCES plats(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- MOUVEMENTS DE STOCK
-- ============================================
CREATE TABLE mouvements_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_id INT NOT NULL,
    type ENUM('entree','sortie','ajustement') NOT NULL,
    quantite DECIMAL(10,2) NOT NULL,
    motif VARCHAR(255),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- COMMANDES FOURNISSEURS
-- ============================================
CREATE TABLE commandes_fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) UNIQUE NOT NULL,
    fournisseur_id INT NOT NULL,
    date_commande DATE NOT NULL,
    date_livraison_prevue DATE,
    statut ENUM('en_attente','commandee','livree','annulee') DEFAULT 'en_attente',
    total DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE commande_fournisseur_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_fournisseur_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    quantite DECIMAL(10,2) NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_fournisseur_id) REFERENCES commandes_fournisseurs(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(id)
) ENGINE=InnoDB;

-- ============================================
-- DONNEES DE DEMONSTRATION
-- ============================================

-- Utilisateurs (mot de passe : "password" pour tous)
INSERT INTO users (nom, prenom, email, password, role, telephone) VALUES
('Admin','Manager','manager@resto.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','manager','0600000001'),
('Dupont','Pierre','serveur@resto.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','serveur','0600000002'),
('Martin','Sophie','cuisine@resto.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','cuisine','0600000003'),
('Bernard','Lucie','caissier@resto.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','caissier','0600000004'),
('Client','Demo','client@demo.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','client','0600000005');

-- Tables
INSERT INTO tables_resto (numero, capacite, emplacement, statut) VALUES
(1,2,'Terrasse','libre'),
(2,4,'Terrasse','libre'),
(3,4,'Salle principale','libre'),
(4,6,'Salle principale','occupee'),
(5,2,'Salle principale','libre'),
(6,8,'Salle VIP','reservee'),
(7,4,'Salle principale','libre'),
(8,2,'Terrasse','libre');

-- Categories
INSERT INTO categories (nom, description, ordre) VALUES
('Entrées','Pour commencer le repas',1),
('Plats principaux','Nos spécialités',2),
('Desserts','Pour finir en douceur',3),
('Boissons','Boissons fraîches et chaudes',4),
('Vins','Sélection de vins',5);

-- Plats
INSERT INTO plats (categorie_id, nom, description, prix, temps_preparation) VALUES
(1,'Salade César','Salade fraîche, poulet, parmesan, croûtons',8.50,10),
(1,'Soupe à l\'oignon','Soupe traditionnelle gratinée',7.00,15),
(1,'Carpaccio de bœuf','Fines tranches de bœuf, parmesan, roquette',12.00,10),
(2,'Steak frites','Entrecôte 200g, frites maison, sauce au poivre',18.50,20),
(2,'Pâtes carbonara','Spaghetti, lardons, crème, parmesan',14.00,15),
(2,'Saumon grillé','Filet de saumon, légumes de saison',19.00,20),
(2,'Pizza Margherita','Tomate, mozzarella, basilic frais',12.00,15),
(2,'Burger maison','Pain brioche, steak haché, cheddar, frites',15.50,18),
(3,'Tiramisu','Dessert italien traditionnel',6.50,5),
(3,'Crème brûlée','Crème vanille caramélisée',7.00,5),
(3,'Fondant au chocolat','Cœur coulant chocolat, glace vanille',7.50,10),
(4,'Coca-Cola 33cl','Boisson gazeuse',3.50,1),
(4,'Eau minérale 50cl','Plate ou gazeuse',2.50,1),
(4,'Café expresso','Café italien',2.00,2),
(4,'Jus d\'orange pressé','Frais maison',4.00,3),
(5,'Bordeaux rouge','Verre de vin rouge',6.00,1),
(5,'Côtes du Rhône','Bouteille 75cl',24.00,1);

-- Fournisseurs
INSERT INTO fournisseurs (nom, contact, telephone, email, adresse) VALUES
('Boucherie Centrale','M. Lefevre','0145678900','contact@boucherie-centrale.fr','12 rue de la Boucherie, Paris'),
('Primeur du Marché','Mme Garcia','0145678901','contact@primeur.fr','5 avenue des Marchés, Lyon'),
('Cave des Vignerons','M. Rousseau','0145678902','vins@cavevignerons.fr','8 chemin des Vignes, Bordeaux'),
('Boulangerie Artisanale','M. Petit','0145678903','contact@boulangerie.fr','3 rue du Pain, Paris');

-- Ingredients
INSERT INTO ingredients (nom, unite, quantite_stock, seuil_alerte, prix_unitaire, fournisseur_id) VALUES
('Bœuf (entrecôte)','kg',15.00,5.00,22.00,1),
('Saumon frais','kg',8.00,3.00,18.00,1),
('Poulet','kg',12.00,4.00,9.00,1),
('Tomate','kg',20.00,5.00,2.50,2),
('Salade verte','kg',5.00,2.00,3.00,2),
('Oignon','kg',10.00,3.00,1.50,2),
('Pommes de terre','kg',30.00,10.00,1.20,2),
('Mozzarella','kg',6.00,2.00,8.00,1),
('Farine','kg',25.00,10.00,1.00,4),
('Pain burger','unite',50.00,20.00,0.80,4),
('Spaghetti','kg',8.00,3.00,2.50,4),
('Lardons','kg',4.00,2.00,12.00,1),
('Crème fraîche','L',5.00,2.00,4.00,1),
('Œufs','unite',100.00,30.00,0.30,1),
('Chocolat noir','kg',3.00,1.00,15.00,4),
('Café grains','kg',4.00,1.00,18.00,4),
('Coca-Cola','bouteille',48.00,20.00,1.50,4),
('Vin rouge Bordeaux','bouteille',24.00,6.00,12.00,3);

-- Commande de demonstration
INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total) VALUES
('CMD-2026-0001',4,2,'sur_place','en_preparation',38.00,3.80,41.80);

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, statut) VALUES
(1,4,1,18.50,18.50,'en_preparation'),
(1,5,1,14.00,14.00,'en_preparation'),
(1,13,2,2.50,5.00,'pret');

-- Reservations de demo
INSERT INTO reservations (nom_client, telephone, email, table_id, date_reservation, heure_reservation, nb_personnes, statut) VALUES
('Famille Durand','0612345678','durand@email.com',6,CURDATE(),'20:00:00',6,'confirmee'),
('M. Lambert','0698765432','lambert@email.com',NULL,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'19:30:00',2,'en_attente');
