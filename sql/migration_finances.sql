-- =====================================================================
-- MIGRATION : Module Finances
-- Ajoute la table des depenses fixes (salaires, loyer, charges, etc.)
-- =====================================================================

USE restaurant_db;

DROP TABLE IF EXISTS depenses;

CREATE TABLE depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie ENUM('salaires','loyer','charges','marketing','equipement','entretien','taxes','autres') NOT NULL,
    libelle VARCHAR(200) NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_depense DATE NOT NULL,
    mode_paiement ENUM('especes','carte','virement','cheque','prelevement') DEFAULT 'virement',
    reference VARCHAR(100),
    user_id INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_date (date_depense),
    INDEX idx_categorie (categorie)
) ENGINE=InnoDB;

-- =====================================================================
-- DONNEES DE DEMONSTRATION (3 derniers mois)
-- =====================================================================

INSERT INTO depenses (categorie, libelle, montant, date_depense, mode_paiement, user_id, notes) VALUES
-- Mois en cours
('loyer',     'Loyer mensuel du local', 2800.00, DATE_FORMAT(CURDATE(), '%Y-%m-05'), 'virement', 1, 'Bail commercial'),
('salaires',  'Salaire serveur (Pierre)', 1850.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'virement', 1, ''),
('salaires',  'Salaire cuisine (Sophie)', 2100.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'virement', 1, ''),
('salaires',  'Salaire caissier (Lucie)', 1750.00, DATE_FORMAT(CURDATE(), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'EDF - Electricite',        320.50, DATE_FORMAT(CURDATE(), '%Y-%m-10'), 'prelevement', 1, ''),
('charges',   'Eau et assainissement',     85.40, DATE_FORMAT(CURDATE(), '%Y-%m-12'), 'prelevement', 1, ''),
('charges',   'Internet et telephone',    79.99, DATE_FORMAT(CURDATE(), '%Y-%m-15'), 'prelevement', 1, ''),
('marketing', 'Pub Facebook & Instagram', 150.00, DATE_FORMAT(CURDATE(), '%Y-%m-08'), 'carte', 1, ''),
('entretien', 'Nettoyage hotte cuisine',  180.00, DATE_FORMAT(CURDATE(), '%Y-%m-14'), 'cheque', 1, ''),

-- Mois precedent (M-1)
('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-28'), 'virement', 1, 'Trois salaries'),
('charges',   'EDF, eau, telephone', 510.30, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),
('marketing', 'Campagne ouverture saison', 280.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-03'), 'carte', 1, ''),
('equipement','Nouveau four professionnel', 1450.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-18'), 'virement', 1, 'Remplacement four casse'),
('taxes',     'TVA mensuelle a reverser',   620.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-20'), 'virement', 1, ''),

-- M-2
('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'EDF, eau, telephone', 495.80, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),
('entretien', 'Reparation lave-vaisselle',  340.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-22'), 'carte', 1, ''),
('taxes',     'Cotisation URSSAF', 1200.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-15'), 'virement', 1, ''),

-- M-3 a M-11 (donnees de tendance)
('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'Charges mensuelles', 520.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'Charges mensuelles', 530.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'Charges mensuelles', 480.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-10'), 'prelevement', 1, ''),

('loyer',     'Loyer mensuel', 2800.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-05'), 'virement', 1, ''),
('salaires',  'Salaires equipe',  5700.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-28'), 'virement', 1, ''),
('charges',   'Charges mensuelles', 510.00, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 6 MONTH), '%Y-%m-10'), 'prelevement', 1, '');

-- =====================================================================
-- DONNEES FACTURES DE DEMO (sur 12 mois pour les graphiques)
-- =====================================================================
-- Pour avoir des donnees de CA realistes, on insere des factures
-- factices reparties sur l'annee (a desactiver si donnees reelles)

INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total, created_at) VALUES
('CMD-DEMO-W01', 1, 2, 'sur_place', 'payee', 280.00, 28.00, 308.00, DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
('CMD-DEMO-W02', 2, 2, 'sur_place', 'payee', 420.50, 42.05, 462.55, DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
('CMD-DEMO-W03', 3, 2, 'sur_place', 'payee', 195.00, 19.50, 214.50, DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
('CMD-DEMO-W04', 4, 2, 'sur_place', 'payee', 612.30, 61.23, 673.53, DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
('CMD-DEMO-W05', 5, 2, 'sur_place', 'payee', 386.00, 38.60, 424.60, DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
('CMD-DEMO-W06', 6, 2, 'sur_place', 'payee', 548.20, 54.82, 603.02, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
('CMD-DEMO-W07', 7, 2, 'sur_place', 'payee', 712.40, 71.24, 783.64, CURDATE());

INSERT INTO factures (numero_facture, commande_id, montant_ht, montant_tva, taux_tva, montant_total, caissier_id, created_at)
SELECT
    CONCAT('FAC-', DATE_FORMAT(created_at, '%Y%m%d'), '-', LPAD(id, 5, '0')),
    id, sous_total, tva, 10.00, total, 4, created_at
FROM commandes WHERE numero_commande LIKE 'CMD-DEMO-W%';

INSERT INTO paiements (facture_id, mode, montant)
SELECT id, IF(id % 2 = 0, 'carte', 'especes'), montant_total FROM factures WHERE numero_facture LIKE 'FAC-%';
