-- =====================================================================
-- MIGRATION : Module Finances
-- Ajoute la table des depenses fixes (salaires, loyer, charges, etc.)
-- Localisation : Cameroun (FCFA, ENEO, CAMWATER, CNPS, etc.)
-- =====================================================================

USE restaurant_db;

DROP TABLE IF EXISTS depenses;

CREATE TABLE depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie ENUM('salaires','loyer','charges','marketing','equipement','entretien','taxes','autres') NOT NULL,
    libelle VARCHAR(200) NOT NULL,
    montant DECIMAL(12,2) NOT NULL,
    date_depense DATE NOT NULL,
    mode_paiement ENUM('especes','carte','virement','cheque','prelevement','mobile_money') DEFAULT 'virement',
    reference VARCHAR(100),
    user_id INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (date_depense),
    INDEX idx_categorie (categorie)
) ENGINE=InnoDB;

-- =====================================================================
-- DONNEES DE DEMONSTRATION (montants en FCFA)
-- =====================================================================

INSERT INTO depenses (categorie, libelle, montant, date_depense, mode_paiement, user_id, notes) VALUES
-- Mois en cours
('loyer',     'Loyer mensuel du local',         350000.00, DATE_FORMAT(CURDATE(), '%Y-%m-05'), 'virement', 1, 'Bail commercial Douala/Akwa'),
('salaires',  'Salaire serveur (Pierre)',       120000.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'mobile_money', 1, 'Orange Money'),
('salaires',  'Salaire cuisine (Sophie)',       150000.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'mobile_money', 1, 'MTN MoMo'),
('salaires',  'Salaire caissier (Lucie)',       110000.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'mobile_money', 1, 'Orange Money'),
('charges',   'ENEO - Electricite',              85000.00, DATE_FORMAT(CURDATE(), '%Y-%m-10'), 'prelevement', 1, 'Facture postpaid'),
('charges',   'CAMWATER - Eau',                  18000.00, DATE_FORMAT(CURDATE(), '%Y-%m-12'), 'prelevement', 1, ''),
('charges',   'Camtel Fibre + Telephone',        35000.00, DATE_FORMAT(CURDATE(), '%Y-%m-15'), 'prelevement', 1, ''),
('marketing', 'Pub Facebook & Instagram',        50000.00, DATE_FORMAT(CURDATE(), '%Y-%m-08'), 'carte',       1, ''),
('entretien', 'Nettoyage hotte cuisine',         45000.00, DATE_FORMAT(CURDATE(), '%Y-%m-14'), 'especes',     1, ''),

-- Mois precedent (M-1)
('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-28'), 'mobile_money', 1, 'Trois salaries'),
('charges',   'ENEO + CAMWATER + Camtel',       142000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),
('marketing', 'Campagne ouverture saison',       75000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-03'), 'carte',       1, ''),
('equipement','Nouveau four professionnel',     420000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-18'), 'virement', 1, 'Remplacement four casse'),
('taxes',     'TVA mensuelle a reverser',       180000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-20'), 'virement', 1, 'DGI'),
('taxes',     'CNPS (cotisations sociales)',     95000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-15'), 'virement', 1, ''),

-- M-2
('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-28'), 'mobile_money', 1, ''),
('charges',   'ENEO + CAMWATER + Camtel',       138000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),
('entretien', 'Reparation lave-vaisselle',       85000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-22'), 'carte',       1, ''),
('taxes',     'Impot sur les societes',         220000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-15'), 'virement', 1, 'DGI - Acompte trimestriel'),

-- M-3 a M-6 (donnees de tendance)
('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-28'), 'mobile_money', 1, ''),
('charges',   'Charges mensuelles',             145000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-28'), 'mobile_money', 1, ''),
('charges',   'Charges mensuelles',             148000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-28'), 'mobile_money', 1, ''),
('charges',   'Charges mensuelles',             132000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel',                  350000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',                380000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-28'), 'mobile_money', 1, ''),
('charges',   'Charges mensuelles',             140000.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-10'), 'prelevement', 1, '');

-- =====================================================================
-- DONNEES FACTURES DE DEMO (CA realiste restaurant Cameroun)
-- Tickets moyens 5 000 - 50 000 FCFA, journees a 60 000 - 250 000 FCFA
-- =====================================================================

DELETE FROM paiements WHERE facture_id IN (SELECT f.id FROM factures f JOIN commandes c ON c.id = f.commande_id WHERE c.numero_commande LIKE 'CMD-DEMO-W%');
DELETE FROM factures WHERE commande_id IN (SELECT id FROM commandes WHERE numero_commande LIKE 'CMD-DEMO-W%');
DELETE FROM commande_items WHERE commande_id IN (SELECT id FROM commandes WHERE numero_commande LIKE 'CMD-DEMO-W%');
DELETE FROM commandes WHERE numero_commande LIKE 'CMD-DEMO-W%';

INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total, created_at) VALUES
('CMD-DEMO-W01', 1, 2, 'sur_place', 'payee',  85000.00,  16362.50, 101362.50, DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
('CMD-DEMO-W02', 2, 2, 'sur_place', 'payee', 142000.00,  27335.00, 169335.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
('CMD-DEMO-W03', 3, 2, 'sur_place', 'payee',  68000.00,  13090.00,  81090.00, DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
('CMD-DEMO-W04', 4, 2, 'sur_place', 'payee', 195000.00,  37537.50, 232537.50, DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
('CMD-DEMO-W05', 5, 2, 'sur_place', 'payee', 118000.00,  22715.00, 140715.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
('CMD-DEMO-W06', 6, 2, 'sur_place', 'payee', 175000.00,  33687.50, 208687.50, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
('CMD-DEMO-W07', 7, 2, 'sur_place', 'payee', 225000.00,  43312.50, 268312.50, CURDATE());

INSERT INTO factures (numero_facture, commande_id, montant_ht, montant_tva, taux_tva, montant_total, caissier_id, created_at)
SELECT
    CONCAT('FAC-', DATE_FORMAT(created_at, '%Y%m%d'), '-', LPAD(id, 5, '0')),
    id, sous_total, tva, 19.25, total, 4, created_at
FROM commandes WHERE numero_commande LIKE 'CMD-DEMO-W%';

INSERT INTO paiements (facture_id, mode, montant)
SELECT f.id, IF(f.id % 2 = 0, 'carte', 'especes'), f.montant_total
FROM factures f
JOIN commandes c ON c.id = f.commande_id
WHERE c.numero_commande LIKE 'CMD-DEMO-W%';
