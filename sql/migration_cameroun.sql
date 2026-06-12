-- ============================================
-- MIGRATION : Adaptation Cameroun
-- ============================================
-- A executer sur une BDD restaurant_db existante.
-- Remplace les plats, ingredients et fournisseurs francais
-- par leurs equivalents camerounais. Conserve les utilisateurs,
-- tables, reservations et l'historique des commandes payees.
-- ============================================

USE restaurant_db;

START TRANSACTION;

SET FOREIGN_KEY_CHECKS = 0;

-- Nettoyage des donnees a remplacer
-- Note : les commandes payees referencent des plats. On ne supprime
-- que les items et commandes non payees pour preserver l'historique.
DELETE FROM commande_fournisseur_items;
DELETE FROM commandes_fournisseurs;
DELETE FROM mouvements_stock;
DELETE FROM plat_ingredient;
DELETE FROM commande_items WHERE commande_id IN (SELECT id FROM commandes WHERE statut <> 'payee');
DELETE FROM commandes WHERE statut <> 'payee';
DELETE FROM ingredients;
DELETE FROM plats;
DELETE FROM categories;
DELETE FROM fournisseurs;

-- Reinitialisation des compteurs auto-increment
ALTER TABLE categories AUTO_INCREMENT = 1;
ALTER TABLE plats AUTO_INCREMENT = 1;
ALTER TABLE ingredients AUTO_INCREMENT = 1;
ALTER TABLE fournisseurs AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- CATEGORIES
-- ============================================
INSERT INTO categories (nom, description, ordre) VALUES
('Entrées','Pour commencer le repas',1),
('Plats principaux','Spécialités camerounaises',2),
('Grillades & Braisés','Viandes et poissons au feu de bois',3),
('Desserts','Pour finir en douceur',4),
('Boissons','Boissons fraîches et locales',5);

-- ============================================
-- PLATS (prix en FCFA)
-- ============================================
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

-- ============================================
-- FOURNISSEURS
-- ============================================
INSERT INTO fournisseurs (nom, contact, telephone, email, adresse) VALUES
('Marché Mokolo','M. Nkoumou','670123456','contact@mokolo.cm','Marché Mokolo, Yaoundé'),
('Marché Mboppi','Mme Ngono','671234567','contact@mboppi.cm','Marché Mboppi, Douala'),
('Pêcherie du Wouri','M. Ebongue','672345678','peche@wouri.cm','Port de pêche, Douala'),
('Boucherie Sahel','M. Hamadou','673456789','contact@bouchsahel.cm','Avenue Kennedy, Yaoundé'),
('SABC Distribution','Service Commercial','677788899','commande@sabc.cm','Bonabéri, Douala');

-- ============================================
-- INGREDIENTS (prix en FCFA)
-- ============================================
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

-- ============================================
-- COMMANDE DE DEMONSTRATION
-- ============================================
INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total) VALUES
('CMD-2026-0001',4,2,'sur_place','en_preparation',12500.00,2406.25,14906.25);

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, statut)
SELECT c.id, p.id, 1, p.prix, p.prix, 'en_preparation'
FROM commandes c, plats p
WHERE c.numero_commande = 'CMD-2026-0001' AND p.nom = 'Ndolé crevettes';

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, statut)
SELECT c.id, p.id, 1, p.prix, p.prix, 'en_preparation'
FROM commandes c, plats p
WHERE c.numero_commande = 'CMD-2026-0001' AND p.nom = 'Poulet DG';

INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, statut)
SELECT c.id, p.id, 1, p.prix, p.prix, 'pret'
FROM commandes c, plats p
WHERE c.numero_commande = 'CMD-2026-0001' AND p.nom = 'Bissap glacé';

COMMIT;

-- ============================================
-- FIN DE LA MIGRATION
-- ============================================
-- Pensez aussi a mettre a jour config/config.php :
--   CURRENCY  = 'FCFA'
--   TVA_RATE  = 19.25
--   TIMEZONE  = 'Africa/Douala'
-- ============================================
