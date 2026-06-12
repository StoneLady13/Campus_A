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
('Plats principaux','Spécialités camerounaises',2),
('Grillades & Braisés','Viandes et poissons au feu de bois',3),
('Desserts','Pour finir en douceur',4),
('Boissons','Boissons fraîches et locales',5);

-- Plats (prix en FCFA)
INSERT INTO plats (categorie_id, nom, description, prix, temps_preparation) VALUES
(1,'Beignets haricots','Beignets de farine accompagnés de haricots et bouillie de maïs',1500.00,15),
(1,'Folon à la viande','Légume vert traditionnel sauté à la viande',2000.00,20),
(1,'Salade d''avocat','Avocat frais, tomate, oignon, citron',1800.00,10),
(2,'Ndolé crevettes','Feuilles de ndolé, crevettes, pâte d''arachide, bâton de manioc',5500.00,45),
(2,'Eru','Feuilles d''eru, waterfufu, peau de bœuf et poisson fumé',4500.00,40),
(2,'Poulet DG','Poulet sauté au plantain mûr, légumes, sauce tomate',6000.00,35),
(2,'Achu soupe jaune','Pilon de macabo, soupe jaune épicée à la viande',5000.00,50),
(2,'Koki','Galette de haricots cornilles cuite à la vapeur dans feuilles de bananier',2500.00,30),
(2,'Mbongo Tchobi','Sauce noire pimentée au poisson ou viande, accompagnée de plantain',5000.00,40),
(2,'Sanga','Maïs frais et feuilles de zom au jus de palme',3500.00,35),
(2,'Kondré','Ragoût de chèvre au plantain non mûr',5500.00,45),
(2,'Bâton de manioc','Bâton de manioc traditionnel (la pièce)',500.00,2),
(3,'Poisson braisé capitaine','Capitaine entier braisé, sauce piquante, miondo',6500.00,30),
(3,'Poulet braisé','Demi-poulet braisé au feu de bois, sauce tomate',5000.00,40),
(3,'Soya brochettes','Brochettes de bœuf épicées (5 pièces)',2000.00,15),
(3,'Porc-épic au piment','Viande de brousse mijotée aux épices locales',7000.00,50),
(4,'Beignets sucrés','Beignets soufflés type cake',1000.00,10),
(4,'Salade de fruits','Mangue, papaye, ananas, banane',2000.00,10),
(4,'Glace vanille-coco','Boule de glace artisanale',1500.00,5),
(5,'Bissap glacé','Jus d''hibiscus frais',1000.00,3),
(5,'Jus de gingembre','Gingembre frais pressé',1000.00,3),
(5,'Folere maison','Boisson traditionnelle à l''oseille',1000.00,3),
(5,'Top Ananas 33cl','Boisson gazeuse locale',700.00,1),
(5,'Eau minérale Tangui 50cl','Eau plate',500.00,1),
(5,'Café Arabica','Café camerounais',800.00,2),
(5,'33 Export 65cl','Bière camerounaise',1500.00,1),
(5,'Vin de palme','Vin de palme frais (verre)',1000.00,1);

-- Fournisseurs
INSERT INTO fournisseurs (nom, contact, telephone, email, adresse) VALUES
('Marché Mokolo','M. Nkoumou','670123456','contact@mokolo.cm','Marché Mokolo, Yaoundé'),
('Marché Mboppi','Mme Ngono','671234567','contact@mboppi.cm','Marché Mboppi, Douala'),
('Pêcherie du Wouri','M. Ebongue','672345678','peche@wouri.cm','Port de pêche, Douala'),
('Boucherie Sahel','M. Hamadou','673456789','contact@bouchsahel.cm','Avenue Kennedy, Yaoundé'),
('SABC Distribution','Service Commercial','677788899','commande@sabc.cm','Bonabéri, Douala');

-- Ingredients (prix en FCFA)
INSERT INTO ingredients (nom, unite, quantite_stock, seuil_alerte, prix_unitaire, fournisseur_id) VALUES
('Feuilles de ndolé','kg',8.00,3.00,1500.00,1),
('Feuilles d''eru','kg',6.00,2.00,2000.00,1),
('Pâte d''arachide','kg',10.00,4.00,2500.00,1),
('Crevettes séchées','kg',5.00,2.00,8000.00,3),
('Poisson fumé','kg',7.00,3.00,5000.00,3),
('Capitaine frais','kg',10.00,3.00,4500.00,3),
('Poulet','kg',20.00,6.00,3000.00,4),
('Bœuf','kg',15.00,5.00,3500.00,4),
('Chèvre','kg',8.00,3.00,4000.00,4),
('Plantain mûr','régime',15.00,5.00,2000.00,2),
('Plantain non mûr','régime',12.00,4.00,1500.00,2),
('Macabo','kg',25.00,8.00,800.00,2),
('Manioc','kg',30.00,10.00,500.00,2),
('Maïs frais','kg',15.00,5.00,700.00,2),
('Haricots cornilles','kg',12.00,4.00,1200.00,2),
('Avocat','kg',10.00,3.00,1500.00,2),
('Tomate','kg',20.00,5.00,800.00,2),
('Oignon','kg',15.00,4.00,700.00,2),
('Piment','kg',3.00,1.00,1500.00,2),
('Gingembre','kg',5.00,2.00,1500.00,2),
('Huile de palme','L',20.00,5.00,1200.00,2),
('Bâton de manioc','unite',100.00,30.00,300.00,2),
('Bissap (oseille)','kg',4.00,1.00,2000.00,2),
('Bière 33 Export','bouteille',60.00,24.00,800.00,5),
('Top Ananas','bouteille',72.00,24.00,400.00,5),
('Eau Tangui','bouteille',48.00,20.00,300.00,5);

-- Commande de demonstration
INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total) VALUES
('CMD-2026-0001',4,2,'sur_place','en_preparation',12500.00,2406.25,14906.25);

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, statut) VALUES
(1,4,1,5500.00,5500.00,'en_preparation'),
(1,6,1,6000.00,6000.00,'en_preparation'),
(1,20,1,1000.00,1000.00,'pret');

-- Reservations de demo
INSERT INTO reservations (nom_client, telephone, email, table_id, date_reservation, heure_reservation, nb_personnes, statut) VALUES
('Famille Durand','0612345678','durand@email.com',6,CURDATE(),'20:00:00',6,'confirmee'),
('M. Lambert','0698765432','lambert@email.com',NULL,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'19:30:00',2,'en_attente');
