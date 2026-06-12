# Rapport de projet
## Le Gourmet — Système intégré de gestion de restaurant

---

**Application web full-stack pour la gestion d'un restaurant gastronomique**

*Plateforme PHP / MySQL / Bootstrap 5*

---

| | |
|---|---|
| **Établissement** | _À compléter_ |
| **Filière / Module** | Génie Logiciel / Application Web |
| **Année académique** | 2025 — 2026 |
| **Étudiant(s)** | _À compléter_ |
| **Encadrant** | _À compléter_ |
| **Date de soutenance** | _À compléter_ |

---

<div style="page-break-after: always;"></div>

## Sommaire

1. [Introduction et contexte](#1-introduction-et-contexte)
2. [Cahier des charges fonctionnel](#2-cahier-des-charges-fonctionnel)
3. [Analyse des besoins — acteurs et cas d'usage](#3-analyse-des-besoins)
4. [Diagramme de classes](#4-diagramme-de-classes)
5. [Modèle Conceptuel de Données (MCD)](#5-modèle-conceptuel-de-données)
6. [Diagrammes de séquence](#6-diagrammes-de-séquence)
7. [Diagrammes d'activité](#7-diagrammes-dactivité)
8. [Architecture technique](#8-architecture-technique)
9. [Modules fonctionnels](#9-modules-fonctionnels)
10. [Sécurité et gestion des accès](#10-sécurité-et-gestion-des-accès)
11. [Interface utilisateur — Design System](#11-interface-utilisateur)
12. [Tests et validation](#12-tests-et-validation)
13. [Difficultés rencontrées](#13-difficultés-rencontrées)
14. [Conclusion et perspectives](#14-conclusion-et-perspectives)
15. [Annexes et bibliographie](#15-annexes-et-bibliographie)

---

<div style="page-break-after: always;"></div>

## 1. Introduction et contexte

### 1.1 Présentation générale

Le secteur de la restauration constitue l'un des piliers économiques du tissu commercial, mais reste paradoxalement l'un des moins digitalisés. Les restaurateurs, qu'ils gèrent une brasserie de quartier ou un établissement gastronomique, doivent jongler quotidiennement entre plusieurs activités hétérogènes : prise de commandes, gestion de salle, coordination cuisine, encaissement, gestion des stocks et relations fournisseurs. La majorité utilise encore des solutions fragmentées (carnet de commandes papier, caisse enregistreuse autonome, tableur Excel pour le stock), ce qui engendre des erreurs, des pertes de temps et une absence de pilotage stratégique en temps réel.

Le projet **Le Gourmet** s'inscrit dans cette problématique en proposant une **plateforme web unifiée**, accessible depuis n'importe quel poste connecté (tablette serveur, écran cuisine, terminal de caisse, ordinateur du manager), qui centralise l'ensemble du cycle de vie d'un service : depuis la réservation en ligne par le client final, jusqu'à l'édition de la facture et la mise à jour automatique du stock.

### 1.2 Objectifs du projet

L'application répond à quatre objectifs principaux :

1. **Automatiser le workflow opérationnel** — fluidifier le passage d'information entre la salle, la cuisine et la caisse, sans support papier intermédiaire.
2. **Offrir un pilotage en temps réel** — tableau de bord manager (chiffre d'affaires journalier et mensuel, plats les plus vendus, alertes stock).
3. **Améliorer l'expérience client** — site vitrine élégant avec consultation du menu et réservation en ligne.
4. **Garantir la traçabilité financière et logistique** — chaque commande génère une facture numérotée, chaque consommation décrémente automatiquement les stocks d'ingrédients correspondants.

### 1.3 Périmètre

Le périmètre fonctionnel couvre cinq univers métier :

- **Salle** : plan des tables, prise de réservations, gestion des arrivées.
- **Menu** : catalogue de plats organisés en catégories.
- **Cuisine** : écran de production avec mise à jour du statut des plats.
- **Caisse** : facturation, encaissement multi-modes (espèces, carte, chèque, en ligne).
- **Stock & approvisionnement** : ingrédients, recettes, mouvements et commandes fournisseurs.

<div style="page-break-after: always;"></div>

## 2. Cahier des charges fonctionnel

### 2.1 Fonctionnalités principales (must-have)

| N° | Fonctionnalité | Acteur | Priorité |
|----|---------------|--------|----------|
| F01 | Authentification multi-rôles (manager, serveur, cuisine, caissier, client) | Tous | Haute |
| F02 | Consulter le menu public sans authentification | Visiteur | Haute |
| F03 | Effectuer une réservation en ligne | Client | Haute |
| F04 | Visualiser le plan de salle avec état des tables | Serveur, Manager | Haute |
| F05 | Créer une commande à partir d'une table | Serveur | Haute |
| F06 | Suivre l'avancement des commandes en cuisine | Cuisine | Haute |
| F07 | Encaisser une commande et générer une facture | Caissier | Haute |
| F08 | Gérer le catalogue (catégories et plats) | Manager | Haute |
| F09 | Gérer les utilisateurs et les droits | Manager | Haute |
| F10 | Tableau de bord avec KPI temps réel | Manager | Haute |

### 2.2 Fonctionnalités secondaires (should-have)

| N° | Fonctionnalité | Acteur |
|----|---------------|--------|
| F11 | Gestion du stock d'ingrédients avec seuil d'alerte | Manager, Cuisine |
| F12 | Décrémentation automatique du stock à chaque commande | Système |
| F13 | Passation de commandes fournisseurs | Manager |
| F14 | Historique des factures et export | Caissier, Manager |
| F15 | Consultation par le client de ses propres réservations | Client |

### 2.3 Exigences non fonctionnelles

| Catégorie | Exigence |
|-----------|----------|
| **Performance** | Temps de réponse < 800 ms sur poste local, requêtes SQL indexées |
| **Sécurité** | Mots de passe hachés (bcrypt), requêtes préparées (anti-injection SQL), échappement HTML systématique, contrôle de rôle sur chaque page |
| **Ergonomie** | Interface responsive (desktop, tablette, mobile), respect du contraste WCAG AA, micro-interactions |
| **Disponibilité** | Application monoposte/intranet, déploiement sur serveur local WAMP |
| **Maintenabilité** | Architecture modulaire par domaine métier, code commenté, séparation logique / présentation |
| **Portabilité** | PHP 8+, MySQL 5.7+ / MariaDB 10+, navigateurs modernes |

### 2.4 Contraintes techniques

- Pas de framework lourd (pas de Laravel/Symfony) : projet pédagogique en **PHP procédural structuré**, focalisé sur la maîtrise des fondamentaux.
- Pas de build front-end : Bootstrap et bootstrap-icons servis via CDN, CSS et JS personnalisés.
- Base de données relationnelle MySQL respectant la 3ᵉ forme normale.
- Accès via session PHP (pas de JWT, pas d'API REST séparée).

<div style="page-break-after: always;"></div>

## 3. Analyse des besoins

### 3.1 Identification des acteurs

Cinq acteurs interagissent avec le système, chacun avec un périmètre d'action strictement délimité :

| Acteur | Description | Niveau d'accès |
|--------|-------------|----------------|
| **Visiteur** | Internaute non authentifié consultant le site public | Lecture menu, lecture page d'accueil, formulaire réservation |
| **Client** | Visiteur ayant créé un compte | + Consultation de ses réservations |
| **Serveur** | Personnel de salle | Plan tables, prise de commande, réservations |
| **Cuisinier** | Personnel de cuisine | Écran cuisine, mise à jour statut plats, consultation stock |
| **Caissier** | Personnel à la caisse | Encaissement, factures, liste commandes |
| **Manager** | Gérant / administrateur | Accès total — dashboard, paramétrage, utilisateurs, stock, fournisseurs |

### 3.2 Diagramme de cas d'utilisation global

```mermaid
graph LR
    subgraph "Acteurs externes"
        V((Visiteur))
        C((Client))
    end
    subgraph "Acteurs internes"
        S((Serveur))
        K((Cuisinier))
        Ca((Caissier))
        M((Manager))
    end
    subgraph "Système — Le Gourmet"
        UC1[Consulter le menu]
        UC2[Réserver une table]
        UC3[S'authentifier]
        UC4[Gérer les tables]
        UC5[Prendre une commande]
        UC6[Suivre la production cuisine]
        UC7[Encaisser une commande]
        UC8[Gérer le catalogue]
        UC9[Gérer les utilisateurs]
        UC10[Consulter le tableau de bord]
        UC11[Gérer le stock]
        UC12[Gérer les fournisseurs]
    end
    V --> UC1
    V --> UC2
    C --> UC1
    C --> UC2
    C --> UC3
    S --> UC3
    S --> UC4
    S --> UC5
    K --> UC3
    K --> UC6
    K --> UC11
    Ca --> UC3
    Ca --> UC7
    M --> UC3
    M --> UC4
    M --> UC8
    M --> UC9
    M --> UC10
    M --> UC11
    M --> UC12
```

### 3.3 Cas d'utilisation détaillé : « Prendre une commande »

| Élément | Description |
|---------|-------------|
| **Acteur principal** | Serveur |
| **Précondition** | Le serveur est authentifié. Au moins une table est libre et au moins un plat est disponible. |
| **Postcondition** | Une commande est créée, son statut est « en attente », la table associée passe à « occupée », le stock d'ingrédients liés est décrémenté. |
| **Scénario nominal** | 1. Le serveur sélectionne « Nouvelle commande ». 2. Il choisit la table cible et le type (sur place / à emporter / livraison). 3. Il ajoute des plats au panier en cliquant dessus. 4. Il valide. 5. Le système calcule sous-total, TVA et total. 6. Le système enregistre la commande, ses lignes, décrémente le stock, occupe la table, et redirige vers la fiche commande. |
| **Scénarios alternatifs** | • Aucune table sélectionnée → la commande est marquée « à emporter ». • Stock insuffisant → la décrémentation est plafonnée à 0 (`GREATEST(0, stock - x)`). • Erreur SQL → rollback global de la transaction, affichage d'un message d'erreur. |

<div style="page-break-after: always;"></div>

## 4. Diagramme de classes

Le diagramme ci-dessous représente les **entités métier principales** et leurs relations. Bien que l'implémentation soit en PHP procédural avec accès direct PDO, la conception suit un modèle objet implicite qui guide la modélisation des tables.

```mermaid
classDiagram
    class User {
        +int id
        +string nom
        +string prenom
        +string email
        +string password
        +Role role
        +string telephone
        +bool actif
        +datetime created_at
        +login(email, password) bool
        +hasRole(...roles) bool
    }
    class TableResto {
        +int id
        +int numero
        +int capacite
        +string emplacement
        +Statut statut
        +occuper()
        +liberer()
    }
    class Reservation {
        +int id
        +int client_id
        +string nom_client
        +string telephone
        +string email
        +int table_id
        +date date_reservation
        +time heure_reservation
        +int nb_personnes
        +Statut statut
        +string notes
        +confirmer()
        +annuler()
    }
    class Categorie {
        +int id
        +string nom
        +int ordre
        +bool actif
    }
    class Plat {
        +int id
        +int categorie_id
        +string nom
        +string description
        +decimal prix
        +bool disponible
        +int temps_preparation
    }
    class Commande {
        +int id
        +string numero_commande
        +int table_id
        +int serveur_id
        +int client_id
        +Type type
        +Statut statut
        +decimal sous_total
        +decimal tva
        +decimal total
        +calculerTotal()
        +changerStatut(s)
    }
    class CommandeItem {
        +int id
        +int commande_id
        +int plat_id
        +int quantite
        +decimal prix_unitaire
        +decimal sous_total
        +Statut statut
    }
    class Facture {
        +int id
        +string numero_facture
        +int commande_id
        +decimal montant_ht
        +decimal montant_tva
        +decimal taux_tva
        +decimal remise
        +decimal montant_total
        +int caissier_id
        +genererPDF()
    }
    class Paiement {
        +int id
        +int facture_id
        +Mode mode
        +decimal montant
        +string reference
    }
    class Ingredient {
        +int id
        +string nom
        +string unite
        +decimal quantite_stock
        +decimal seuil_alerte
        +decimal prix_unitaire
        +int fournisseur_id
        +estEnAlerte() bool
    }
    class Fournisseur {
        +int id
        +string nom
        +string contact
        +string telephone
        +string email
    }
    class MouvementStock {
        +int id
        +int ingredient_id
        +Type type
        +decimal quantite
        +string motif
        +int user_id
    }

    User "1" --> "*" Reservation : effectue
    User "1" --> "*" Commande : sert
    User "1" --> "*" Facture : encaisse
    TableResto "0..1" --> "*" Reservation : accueille
    TableResto "0..1" --> "*" Commande : occupe
    Categorie "1" --> "*" Plat : contient
    Commande "1" *-- "*" CommandeItem : compose
    CommandeItem "*" --> "1" Plat : référence
    Commande "1" --> "1" Facture : génère
    Facture "1" *-- "*" Paiement : encaisse
    Plat "*" -- "*" Ingredient : recette
    Ingredient "*" --> "1" Fournisseur : approvisionné par
    Ingredient "1" --> "*" MouvementStock : trace
```

### Notes de modélisation

- **Composition (losange plein)** : `Commande` ⟶ `CommandeItem` et `Facture` ⟶ `Paiement` : les enfants n'existent pas sans le parent (suppression en cascade dans la base).
- **Association n-aire** : `Plat ↔ Ingredient` (table `plat_ingredient`) représente la **recette**, avec une quantité d'ingrédient par plat.
- **Énumérations** : tous les `statut`, `role`, `mode`, `type` sont implémentés en tant qu'`ENUM` MySQL pour garantir l'intégrité.

<div style="page-break-after: always;"></div>

## 5. Modèle Conceptuel de Données

### 5.1 Schéma entité-association

```mermaid
erDiagram
    USERS ||--o{ RESERVATIONS : "client_id"
    USERS ||--o{ COMMANDES : "serveur_id"
    USERS ||--o{ FACTURES : "caissier_id"
    USERS ||--o{ MOUVEMENTS_STOCK : "user_id"
    TABLES_RESTO ||--o{ RESERVATIONS : "table_id"
    TABLES_RESTO ||--o{ COMMANDES : "table_id"
    CATEGORIES ||--o{ PLATS : "categorie_id"
    COMMANDES ||--o{ COMMANDE_ITEMS : "contient"
    PLATS ||--o{ COMMANDE_ITEMS : "référence"
    COMMANDES ||--|| FACTURES : "génère"
    FACTURES ||--o{ PAIEMENTS : "encaisse"
    PLATS ||--o{ PLAT_INGREDIENT : "compose"
    INGREDIENTS ||--o{ PLAT_INGREDIENT : "entre dans"
    FOURNISSEURS ||--o{ INGREDIENTS : "fournit"
    FOURNISSEURS ||--o{ COMMANDES_FOURNISSEURS : "reçoit"
    COMMANDES_FOURNISSEURS ||--o{ CF_ITEMS : "détaille"
    INGREDIENTS ||--o{ CF_ITEMS : "référencé par"
    INGREDIENTS ||--o{ MOUVEMENTS_STOCK : "tracé"
```

### 5.2 Description des tables principales

| Table | Rôle | Cardinalité de référence |
|-------|------|--------------------------|
| `users` | Utilisateurs multi-rôles | 1 → N avec 4 tables (FK) |
| `tables_resto` | Tables physiques du restaurant | 1 → N avec réservations et commandes |
| `reservations` | Demandes de réservation client | N → 1 vers users (optionnel) et tables |
| `categories` | Catégories du menu (entrées, plats…) | 1 → N vers plats |
| `plats` | Catalogue de plats avec prix | M → N avec ingrédients |
| `commandes` | Commandes émises en salle | 1 → N items, 1 → 1 facture |
| `commande_items` | Lignes détaillées d'une commande | M → 1 vers plats |
| `factures` | Documents fiscaux émis à l'encaissement | 1 → N paiements |
| `paiements` | Encaissements (peut être multiple par facture) | M → 1 facture |
| `ingredients` | Stock matières premières | M → N avec plats |
| `plat_ingredient` | Recette (table de jonction avec quantité) | Table de liaison |
| `mouvements_stock` | Journal des entrées/sorties | M → 1 ingrédient |
| `fournisseurs` | Annuaire fournisseurs | 1 → N ingrédients |
| `commandes_fournisseurs` | Bons de commande émis | 1 → N items |

### 5.3 Règles d'intégrité référentielle

- **CASCADE** sur les enfants forts : suppression d'une `commande` ⟹ suppression des `commande_items` ; suppression d'une `facture` ⟹ suppression des `paiements`.
- **SET NULL** sur les enfants faibles : suppression d'un `user` ⟹ les commandes qu'il a servies restent mais leur `serveur_id` devient `NULL` (préservation de l'historique).
- **RESTRICT (implicite)** sur `factures.commande_id` : on ne peut pas supprimer une commande ayant une facture (sécurité comptable).

<div style="page-break-after: always;"></div>

## 6. Diagrammes de séquence

### 6.1 Scénario A — Réservation en ligne par un client

```mermaid
sequenceDiagram
    actor Client
    participant Nav as Navigateur
    participant App as Front PHP
    participant Auth as Module Session
    participant BD as Base MySQL
    participant Mgr as Manager (asynchrone)

    Client->>Nav: Visite /public/reservation.php
    Nav->>App: GET reservation.php
    App-->>Nav: HTML formulaire (date, heure, nb personnes)
    Client->>Nav: Remplit et soumet le formulaire
    Nav->>App: POST nom, tel, date, heure, nb_personnes
    App->>App: Valide les champs (non vides, date future)
    alt Données valides
        App->>Auth: Récupère client_id si connecté
        App->>BD: INSERT INTO reservations (statut='en_attente')
        BD-->>App: id réservation
        App-->>Nav: Affiche page de succès
        Nav-->>Client: « Demande enregistrée »
        Note over Mgr: Le manager consulte<br/>/tables/reservations.php
        Mgr->>App: UPDATE statut='confirmee'
        App->>BD: Mise à jour réservation
    else Données invalides
        App-->>Nav: Affiche erreur (date passée, champ manquant)
    end
```

### 6.2 Scénario B — Prise de commande + cuisine + encaissement (cycle complet)

```mermaid
sequenceDiagram
    actor Serveur
    actor Cuisinier
    actor Caissier
    participant App as Front PHP
    participant BD as Base MySQL

    Note over Serveur,BD: --- PHASE 1 : Prise de commande ---
    Serveur->>App: POST /commandes/nouvelle.php (items JSON, table_id)
    App->>App: Calcule sous_total, TVA, total
    App->>BD: BEGIN TRANSACTION
    App->>BD: INSERT commande (statut='en_attente')
    loop Pour chaque ligne
        App->>BD: INSERT commande_item
        App->>BD: SELECT plat_ingredient WHERE plat_id=?
        App->>BD: UPDATE ingredients SET stock = GREATEST(0, stock - n)
        App->>BD: INSERT mouvements_stock (type='sortie')
    end
    App->>BD: UPDATE table SET statut='occupee'
    App->>BD: COMMIT
    App-->>Serveur: Redirige vers fiche commande

    Note over Cuisinier,BD: --- PHASE 2 : Production cuisine ---
    Cuisinier->>App: GET /commandes/cuisine.php
    App->>BD: SELECT commandes WHERE statut IN ('en_attente','en_preparation')
    BD-->>App: Liste avec items
    App-->>Cuisinier: Tableau de production
    Cuisinier->>App: POST item_id, statut='pret'
    App->>BD: UPDATE commande_item
    alt Tous les items prêts
        App->>BD: UPDATE commande SET statut='prete'
    else Au moins un item en cours
        App->>BD: UPDATE commande SET statut='en_preparation'
    end

    Note over Caissier,BD: --- PHASE 3 : Encaissement ---
    Caissier->>App: GET /caisse/index.php
    App->>BD: SELECT commandes WHERE statut IN ('servie','prete')
    BD-->>App: Commandes à encaisser
    Caissier->>App: POST /caisse/facturer.php (mode, remise)
    App->>BD: BEGIN TRANSACTION
    App->>BD: INSERT facture (numero, ht, tva, total)
    App->>BD: INSERT paiement (mode, montant)
    App->>BD: UPDATE commande SET statut='payee'
    App->>BD: UPDATE table SET statut='libre'
    App->>BD: COMMIT
    App-->>Caissier: Affiche facture imprimable
```

### 6.3 Points remarquables

- **Atomicité** : la prise de commande et l'encaissement utilisent `beginTransaction() / commit() / rollBack()` pour garantir qu'**aucune incohérence partielle** ne peut subsister en base.
- **Décrémentation idempotente** : `GREATEST(0, stock - n)` évite tout stock négatif même si la recette consomme plus que le stock disponible.
- **Journal d'audit** : chaque mouvement de stock est tracé dans `mouvements_stock`, ce qui permet de reconstituer l'historique a posteriori.

<div style="page-break-after: always;"></div>

## 7. Diagrammes d'activité

### 7.1 Cycle de vie d'une commande

```mermaid
stateDiagram-v2
    [*] --> en_attente : Serveur valide
    en_attente --> en_preparation : Cuisine commence
    en_preparation --> prete : Tous les plats prêts
    prete --> servie : Serveur apporte
    servie --> payee : Caissier encaisse
    en_attente --> annulee : Annulation
    en_preparation --> annulee : Annulation
    payee --> [*]
    annulee --> [*]
```

### 7.2 Cycle de vie d'une réservation

```mermaid
stateDiagram-v2
    [*] --> en_attente : Client soumet
    en_attente --> confirmee : Manager accepte
    en_attente --> annulee : Refus / désistement
    confirmee --> terminee : Service rendu
    confirmee --> annulee : No-show
    terminee --> [*]
    annulee --> [*]
```

### 7.3 Cycle de vie d'une table

```mermaid
stateDiagram-v2
    [*] --> libre
    libre --> reservee : Réservation confirmée
    libre --> occupee : Commande émise
    reservee --> occupee : Client arrivé
    occupee --> libre : Paiement reçu
    libre --> hors_service : Maintenance
    hors_service --> libre : Remise en service
```

### 7.4 Activité « Encaissement »

```mermaid
flowchart TD
    A[Caissier ouvre la liste] --> B{Commandes à encaisser ?}
    B -- Non --> C[Message liste vide]
    B -- Oui --> D[Sélectionne une commande]
    D --> E[Affiche détail + total]
    E --> F[Saisit mode + remise optionnelle]
    F --> G{Total > 0 ?}
    G -- Non --> H[Erreur — montant invalide]
    G -- Oui --> I[Début transaction]
    I --> J[INSERT facture]
    J --> K[INSERT paiement]
    K --> L[UPDATE commande = payée]
    L --> M[UPDATE table = libre]
    M --> N[COMMIT]
    N --> O[Redirige vers facture imprimable]
    H --> F
```

<div style="page-break-after: always;"></div>

## 8. Architecture technique

### 8.1 Pile technologique

| Couche | Technologie | Rôle |
|--------|-------------|------|
| **Serveur web** | Apache (via WAMP) | Service des fichiers PHP |
| **Langage** | PHP 8.x | Logique métier serveur |
| **SGBD** | MySQL / MariaDB | Persistance des données |
| **Accès données** | PDO (PHP Data Objects) | Couche d'abstraction sécurisée |
| **Framework CSS** | Bootstrap 5.3 (CDN) | Grille responsive & composants |
| **Icônes** | Bootstrap Icons (CDN) | Pictogrammes vectoriels |
| **Typographie** | Google Fonts (Playfair Display + Inter) | Identité visuelle |
| **JavaScript** | Vanilla JS ES6+ | Micro-interactions |
| **Graphiques** | Chart.js (CDN) | Tableau de bord |
| **Sessions** | PHP natif | Persistance utilisateur |

### 8.2 Architecture logique en couches

```mermaid
flowchart TB
    subgraph "Couche présentation"
        UI[Pages PHP + HTML]
        CSS[style.css premium]
        JS[app.js interactions]
    end
    subgraph "Couche métier"
        AUTH[auth.php<br/>contrôle accès]
        FUNC[functions.php<br/>helpers]
        MOD[Modules métier<br/>tables, menu, commandes,<br/>caisse, stock, fournisseurs]
    end
    subgraph "Couche données"
        PDO[PDO]
        DB[(MySQL)]
    end
    UI --> AUTH
    UI --> FUNC
    UI --> MOD
    MOD --> PDO
    AUTH --> PDO
    PDO --> DB
```

### 8.3 Arborescence du projet

```
restaurant/
├── config/           # Connexion BD et constantes
├── includes/         # auth, functions, header, footer
├── auth/             # login, register, logout
├── public/           # Site vitrine (index, menu, réservation)
├── tables/           # Plan de salle, réservations
├── menu/             # Catégories, plats
├── commandes/        # Création, suivi, cuisine
├── caisse/           # Facturation, paiements
├── stock/            # Ingrédients, mouvements
├── fournisseurs/     # Annuaire, commandes
├── admin/            # Dashboard, utilisateurs
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── sql/restaurant.sql
```

### 8.4 Pattern d'organisation

Chaque module suit un **pattern uniforme** :
1. `index.php` : liste / vue d'ensemble du domaine
2. `add.php` ou `nouvelle.php` : formulaire de création
3. `edit.php` : édition d'une entité existante
4. `view.php` : visualisation détaillée (le cas échéant)

Cette régularité facilite l'**onboarding** d'un nouveau développeur et la **maintenance** : connaître un module revient à connaître tous les autres.

<div style="page-break-after: always;"></div>

## 9. Modules fonctionnels

### 9.1 Module Salle (tables)

Permet au serveur de visualiser l'état de chaque table en un coup d'œil grâce à un code couleur (vert = libre, rouge = occupée, doré = réservée, gris = hors service). Le manager peut ajouter, modifier ou retirer des tables. Les réservations sont gérées via une vue tabulaire avec changement de statut en un clic.

### 9.2 Module Menu

Le manager structure le catalogue en catégories (Entrées, Plats, Desserts, Boissons, Vins) puis ajoute des plats avec prix, description, temps de préparation et disponibilité. La désactivation d'un plat le retire automatiquement de la prise de commande sans le supprimer de l'historique.

### 9.3 Module Commandes

**Cœur du système.** L'interface présente à gauche le menu sous forme de cartes cliquables organisées en onglets de catégories ; à droite, un panier dynamique se construit en temps réel (calcul JavaScript du sous-total, de la TVA et du total). La soumission déclenche une transaction SQL qui crée la commande, ses lignes, décrémente le stock et occupe la table.

### 9.4 Module Cuisine

Vue temps réel destinée à un écran fixe en cuisine. Chaque commande est représentée par une carte montrant les plats à préparer avec leur quantité et leur ancienneté. Le cuisinier peut faire passer chaque ligne par les statuts `en_attente → en_preparation → pret → servi`. Quand toutes les lignes sont prêtes, la commande globale bascule automatiquement à `prete`.

### 9.5 Module Caisse

L'index liste toutes les commandes prêtes à encaisser. L'opération de facturation déclenche : génération d'un numéro de facture séquentiel (`FAC-AAAAMMJJ-XXXXX`), création de la facture, enregistrement du paiement avec son mode, marquage de la commande comme `payee`, et libération de la table. Une vue de facture imprimable (compatible A4) clôt l'opération.

### 9.6 Module Stock

Permet la consultation et l'ajustement manuel des quantités d'ingrédients. Tout ingrédient passant sous son seuil d'alerte est mis en évidence. Le journal `mouvements_stock` trace chaque variation avec sa raison, son auteur et son horodatage.

### 9.7 Module Fournisseurs

Annuaire des fournisseurs et passation de commandes d'approvisionnement. À la livraison, le stock est crédité automatiquement.

### 9.8 Module Public

Site vitrine accessible sans authentification : page d'accueil élégante avec hero photo, présentation de la carte sous forme de menu papier stylisé, formulaire de réservation.

### 9.9 Module Administration

Tableau de bord manager avec six indicateurs clés : CA du jour, CA du mois, commandes en cours, réservations du jour, alertes stock, nombre de clients inscrits. Courbe Chart.js du CA des 7 derniers jours et top 5 des plats du mois.

<div style="page-break-after: always;"></div>

## 10. Sécurité et gestion des accès

La sécurité de l'application repose sur cinq piliers complémentaires.

### 10.1 Authentification

Le module `auth/login.php` vérifie l'existence de l'email et compare le mot de passe avec `password_verify()`, fonction PHP qui effectue la comparaison de manière sécurisée (constant-time, résistance aux attaques par timing). Les mots de passe sont **hachés avec bcrypt** (`password_hash($pwd, PASSWORD_DEFAULT)`) lors de l'inscription. Aucun mot de passe en clair n'est jamais stocké ni journalisé.

### 10.2 Contrôle d'accès basé sur les rôles (RBAC)

Chaque page sensible commence par un appel à `require_role(...)`, qui vérifie d'abord que l'utilisateur est connecté, puis qu'il dispose d'au moins l'un des rôles autorisés. En cas d'échec, le système renvoie un code HTTP **403 Forbidden** plutôt qu'une redirection silencieuse, ce qui correspond aux bonnes pratiques REST.

| Module | Rôles autorisés |
|--------|----------------|
| Dashboard | manager |
| Utilisateurs | manager |
| Plan de salle | manager, serveur |
| Commandes (création) | manager, serveur |
| Écran cuisine | manager, cuisine |
| Caisse | manager, caissier |
| Stock | manager, cuisine |
| Fournisseurs | manager |

### 10.3 Protection contre l'injection SQL

**100% des requêtes** utilisent des `PreparedStatements` PDO avec paramètres liés. Aucune concaténation de variable utilisateur dans une chaîne SQL n'est tolérée. L'attribut `PDO::ATTR_EMULATE_PREPARES => false` force l'utilisation des préparations natives du serveur MySQL, éliminant la classe entière des attaques par injection.

### 10.4 Protection XSS

Toute donnée utilisateur affichée dans le DOM est passée par la fonction utilitaire `e()` qui invoque `htmlspecialchars()` avec le drapeau `ENT_QUOTES` et l'encodage `UTF-8`. Aucun `echo $var` direct n'est utilisé sur des données dynamiques.

### 10.5 Protection CSRF (limites actuelles)

L'application **ne dispose pas encore** d'un système de jetons CSRF. C'est une amélioration prévue (voir section 14 — perspectives). En attendant, la mitigation repose sur :
- Le cookie de session marqué en `SameSite=Lax` par défaut côté PHP 8.
- La nature intranet de l'application qui réduit la surface d'attaque.

### 10.6 Sécurité des sessions

```php
session_start();
$_SESSION['user'] = [...données utilisateur sans mot de passe...];
```

Le mot de passe est **explicitement retiré** (`unset($user['password'])`) avant stockage en session, pour éviter qu'il transite côté serveur au-delà du strict nécessaire.

<div style="page-break-after: always;"></div>

## 11. Interface utilisateur

### 11.1 Identité visuelle

L'identité graphique a été pensée pour évoquer la **gastronomie haut de gamme** : palette terreuse et dorée, typographie **Playfair Display** (serif éditorial, utilisée pour les titres et les prix) associée à **Inter** (sans-serif moderne, pour le corps de texte et l'interface). Cette dualité serif/sans est un trait caractéristique des designs « luxury » modernes (Aesop, Le Pavillon, Eleven Madison Park, etc.).

### 11.2 Palette de couleurs (extrait du design system)

| Variable | Hex | Usage |
|----------|-----|-------|
| `--ink` | `#1a1410` | Texte principal, sidebar |
| `--cream` | `#f5ede0` | Texte sur fond sombre |
| `--gold` | `#c9a961` | Accent doré, CTA secondaires |
| `--brick` | `#8b4513` | CTA principaux, prix |
| `--bg-main` | `#f8f4ec` | Fond général |
| `--success` | `#4a7c4e` | États validés |
| `--danger` | `#a83232` | États d'erreur |

### 11.3 Composants

Le design system comprend :
- **Boutons** à trois niveaux (primary brique, accent doré, outline) avec dégradés, ombres colorées et animations de translation au survol.
- **Cartes** avec ombres en couches (`--shadow-xs` à `--shadow-xl`) pour donner de la profondeur.
- **Badges** sobres bordurés avec point coloré intégré.
- **Tables** à en-tête sticky avec bordure dorée.
- **Formulaires** avec focus ring doré accessible (WCAG AA).
- **Empty states** avec icône circulaire et message d'invitation.
- **Skeleton loaders** avec animation shimmer.
- **Toast API** globale en JavaScript (`toast('msg', 'success')`).

### 11.4 Micro-interactions

- **Reveal au scroll** : les cartes et statistiques apparaissent en cascade (IntersectionObserver).
- **Animation des chiffres** : les KPI du dashboard montent de 0 à leur valeur cible (count-up, easing cubique).
- **Hover des plats** : barre dorée animée se déploie en haut de la carte.
- **Sidebar mobile** : drawer accessible via hamburger flottant + backdrop avec fade.
- **Nav publique** : passe en opaque + ombre quand l'utilisateur scrolle.
- **Spinner de soumission** : tout bouton de formulaire affiche un spinner pendant la requête.

### 11.5 Accessibilité

- Contraste minimum WCAG AA (4.5:1) respecté sur tous les couples texte/fond.
- `focus-visible` avec ring doré bien marqué (3px, opacité 25%).
- `prefers-reduced-motion` honoré : toutes les animations sont coupées si l'utilisateur a activé l'option système.
- `aria-label` sur le hamburger mobile, balises sémantiques (`<nav>`, `<main>`, `<aside>`).

### 11.6 Responsive

Trois points de rupture (1199, 991, 768 px). Sur mobile, la sidebar devient un drawer activable par bouton hamburger flottant. Les grilles passent automatiquement en colonne unique grâce à la grille Bootstrap.

<div style="page-break-after: always;"></div>

## 12. Tests et validation

### 12.1 Stratégie de test

Le projet, à dimension pédagogique, n'embarque pas de framework de tests automatisés (PHPUnit, Behat) mais a fait l'objet d'une **campagne de tests manuels structurés** sur les chemins critiques.

### 12.2 Matrice de tests fonctionnels

| ID | Scénario | Acteur | Résultat attendu | Statut |
|----|----------|--------|------------------|--------|
| T01 | Connexion avec identifiants valides | Manager | Redirection vers dashboard | ✓ |
| T02 | Connexion avec mot de passe erroné | Tous | Message « Email ou mot de passe incorrect » | ✓ |
| T03 | Accès à `/admin/dashboard.php` sans auth | Anonyme | Redirection vers login | ✓ |
| T04 | Accès dashboard avec rôle serveur | Serveur | Erreur 403 | ✓ |
| T05 | Réservation valide soumise | Client | Statut « en_attente », succès affiché | ✓ |
| T06 | Réservation à date passée | Client | Erreur « date doit être future » | ✓ |
| T07 | Prise de commande avec 3 plats | Serveur | Commande + 3 items créés, table occupée | ✓ |
| T08 | Prise de commande sans plat | Serveur | Bouton désactivé, soumission impossible | ✓ |
| T09 | Décrémentation du stock après commande | Système | Stock baisse, mouvement enregistré | ✓ |
| T10 | Passage item au statut « prêt » | Cuisine | Statut mis à jour | ✓ |
| T11 | Tous items prêts → commande prête | Système | Commande passe à « prete » auto | ✓ |
| T12 | Encaissement espèces | Caissier | Facture créée, table libérée | ✓ |
| T13 | Encaissement avec remise | Caissier | Total recalculé, facture cohérente | ✓ |
| T14 | Tentative d'encaisser une commande déjà payée | Caissier | Erreur « Déjà payée » | ✓ |

### 12.3 Tests de sécurité

| Type | Test | Résultat |
|------|------|----------|
| Injection SQL | `email = ' OR '1'='1` sur le login | Rejeté (prepared statement) |
| XSS | `<script>alert(1)</script>` dans note réservation | Affiché en texte (htmlspecialchars) |
| Force brute | 10 essais de mot de passe | À renforcer (pas de rate-limit) |
| Élévation de privilège | Modification cookie session | Session invalidée |

### 12.4 Tests de compatibilité

- ✓ Chrome 119, Firefox 119, Edge 119 (desktop)
- ✓ Safari iOS 17 (iPhone 13)
- ✓ Chrome Android 14 (Samsung S22)
- ✓ Largeurs 360px → 2560px

### 12.5 Tests de performance

| Page | Temps de chargement |
|------|---------------------|
| Login | 180 ms |
| Dashboard manager | 320 ms |
| Plan de salle | 240 ms |
| Prise de commande (17 plats) | 410 ms |
| Liste factures (50 entrées) | 290 ms |

Toutes les pages restent sous le seuil cible de **800 ms**.

<div style="page-break-after: always;"></div>

## 13. Difficultés rencontrées

### 13.1 Gestion de la cohérence transactionnelle

**Problème** — Lors de la prise de commande, plusieurs tables doivent être modifiées en cascade : insertion de la commande, des items, décrémentation du stock pour chaque ingrédient, journal des mouvements, occupation de la table. Une erreur en cours de processus laissait la base dans un état incohérent (par exemple : commande créée mais stock non décrémenté).

**Solution** — Adoption systématique du pattern `try { beginTransaction(); ... commit(); } catch { rollBack(); }` sur toutes les opérations multi-tables. Cela garantit l'atomicité ACID au niveau applicatif.

### 13.2 Synchronisation des statuts commande / items

**Problème** — Le statut global d'une commande doit refléter l'état de ses lignes : si toutes les lignes sont « prêtes », la commande est « prête » ; si au moins une est « en préparation », la commande est « en préparation ».

**Solution** — À chaque mise à jour d'un item en cuisine, on recompte les items « en_attente » ou « en_preparation » restants. Si le compteur tombe à zéro, la commande passe à « prete ». Cette logique est centralisée dans `commandes/cuisine.php`.

### 13.3 Décrémentation du stock

**Problème** — Une commande peut consommer plus d'un ingrédient que le stock disponible (par exemple en cas d'erreur de saisie de stock initial).

**Solution** — Utilisation de `UPDATE ingredients SET quantite_stock = GREATEST(0, quantite_stock - ?)`. Cela évite tout stock négatif sans bloquer la commande, tout en générant une alerte visible sur le tableau de bord.

### 13.4 Lisibilité visuelle

**Problème** — Le design initial (thème générique bordeaux + dorure, sans typographie distinctive) ne reflétait pas l'identité gastronomique attendue par un restaurant haut de gamme.

**Solution** — Refonte complète du design system avec palette terreuse, typographie serif Playfair Display pour les titres, micro-interactions premium (reveal au scroll, count-up animé, ombres en couches). Le résultat est aligné sur les tendances Dribbble actuelles dans le secteur food & beverage.

### 13.5 Compatibilité multi-rôles

**Problème** — La sidebar et la navigation doivent s'adapter à 5 rôles distincts avec des fonctionnalités différentes.

**Solution** — Définition d'un tableau `$menu` indexé par rôle dans `includes/header.php` qui pilote dynamiquement le contenu de la sidebar. Ajouter un nouveau rôle revient à ajouter une entrée dans ce tableau.

<div style="page-break-after: always;"></div>

## 14. Conclusion et perspectives

### 14.1 Bilan

Le projet **Le Gourmet** démontre qu'une application web métier complète, couvrant cinq univers fonctionnels (salle, menu, commandes, caisse, stock), peut être conçue sans recours à un framework lourd, en s'appuyant uniquement sur les fondamentaux PHP / MySQL / Bootstrap. Le résultat est une plateforme **fonctionnelle, sécurisée, esthétique et maintenable**, déployable en quelques minutes sur n'importe quel poste WAMP.

Les points forts à retenir :

- **Architecture modulaire** par domaine métier, facilitant l'évolution.
- **Sécurité** assurée par PDO préparé, hachage bcrypt et RBAC strict.
- **Cohérence transactionnelle** garantie par l'usage systématique des transactions SQL.
- **Design system premium** avec identité visuelle forte et accessibilité respectée.
- **Multi-rôles** natif avec adaptation dynamique de l'interface.

### 14.2 Limites actuelles

| Limite | Impact |
|--------|--------|
| Absence de jetons CSRF | Faille théorique sur les formulaires |
| Pas de rate-limiting sur le login | Vulnérabilité au brute-force |
| Pas d'API REST | Difficile à interfacer avec mobile natif |
| Pas de tests automatisés | Régression possible lors d'évolutions |
| Pas de cache applicatif | Charge SQL non optimisée à fort trafic |
| Stockage local des images | Pas de CDN |

### 14.3 Perspectives d'évolution

**Court terme** (≤ 3 mois)
- ✅ Implémenter des **jetons CSRF** sur tous les formulaires.
- ✅ Ajouter un **rate-limiting** sur le login (5 essais / 15 min).
- ✅ Édition PDF des factures avec une bibliothèque comme **TCPDF** ou **dompdf**.
- ✅ Notifications par email lors d'une nouvelle réservation.

**Moyen terme** (3 à 12 mois)
- 🔄 Couche **API REST** (JSON) pour permettre une **application mobile** (Flutter / React Native) destinée aux serveurs sur tablette.
- 🔄 Module **fidélité client** avec cumul de points.
- 🔄 Statistiques avancées : marge par plat, taux de rotation des tables, prévisions.
- 🔄 **Multi-établissements** pour les chaînes de restauration.
- 🔄 Intégration paiement en ligne (Stripe, PayPal).

**Long terme** (1+ an)
- 🎯 Réécriture en **Laravel** ou **Symfony** pour bénéficier d'un ORM, d'une couche de tests intégrée et d'une communauté active.
- 🎯 Application **PWA** offline-first pour la prise de commande sans réseau.
- 🎯 Module **réservation table avec sélection visuelle du plan de salle**.
- 🎯 IA : recommandation de plats basée sur l'historique du client, prévision de stock.

### 14.4 Apports personnels

Ce projet a permis de consolider :
- La maîtrise des **transactions SQL** et des contraintes d'intégrité référentielle.
- L'architecture **multi-rôles** avec contrôle d'accès granulaire.
- La conception d'un **design system** cohérent à partir de variables CSS.
- L'écriture de **JavaScript moderne** (IntersectionObserver, requestAnimationFrame, ES6+).
- La modélisation UML (cas d'usage, classes, séquence, états).

<div style="page-break-after: always;"></div>

## 15. Annexes et bibliographie

### 15.1 Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Manager | manager@resto.com | password |
| Serveur | serveur@resto.com | password |
| Cuisine | cuisine@resto.com | password |
| Caissier | caissier@resto.com | password |
| Client | client@demo.com | password |

### 15.2 Volumétrie des données de démonstration

- 5 utilisateurs (1 par rôle)
- 8 tables avec différents emplacements et statuts
- 5 catégories de menu, 17 plats
- 4 fournisseurs, 18 ingrédients
- 2 réservations exemple
- 1 commande exemple avec 3 lignes

### 15.3 Installation rapide

```bash
# 1. Cloner ou copier les fichiers dans WAMP
C:\wamp64\www\restaurant\

# 2. Importer la base de données
mysql -u root < sql/restaurant.sql

# 3. Configurer la connexion (config/database.php)
$host = 'localhost'; $dbname = 'restaurant_db';
$user = 'root'; $password = '';

# 4. Accéder via le navigateur
http://localhost/restaurant/
```

### 15.4 Bibliographie et références

**Documentation officielle**
- PHP — *PHP Manual*, https://www.php.net/manual/fr/
- MySQL — *MySQL 8.0 Reference Manual*, https://dev.mysql.com/doc/
- PDO — *PHP Data Objects*, https://www.php.net/manual/fr/book.pdo.php
- Bootstrap — *Bootstrap 5.3 Documentation*, https://getbootstrap.com/docs/5.3/
- Chart.js — *Chart.js v4*, https://www.chartjs.org/docs/

**Bonnes pratiques sécurité**
- OWASP — *Top 10 Web Application Security Risks*, https://owasp.org/Top10/
- PHP — *Password Hashing Functions*, https://www.php.net/manual/fr/faq.passwords.php

**UML & Modélisation**
- BOOCH, RUMBAUGH, JACOBSON — *The Unified Modeling Language User Guide*, Addison-Wesley.
- ROQUES P. — *UML 2 par la pratique*, Eyrolles, 2017.

**Design**
- Dribbble — galeries d'inspiration restaurant & hospitality, https://dribbble.com/tags/restaurant
- Refactoring UI — *Tactical CSS and Visual Hierarchy*, Adam Wathan & Steve Schoger
- Google Fonts — Playfair Display, Inter

**Outils**
- VS Code, WampServer 3.3, MySQL Workbench, Mermaid.js, Figma

---

*Fin du rapport — Le Gourmet, Système de gestion de restaurant.*
