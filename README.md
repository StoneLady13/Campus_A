# Le Gourmet — Système de gestion de restaurant

Application web full-stack pour la gestion complète d'un restaurant gastronomique.
Stack : **PHP 8 / MySQL / Bootstrap 5** — sans framework, déployable en quelques minutes sur WAMP.

## Aperçu

- 🍽️ Plan de salle interactif avec gestion des tables
- 📋 Catalogue de menu (catégories + plats) avec disponibilité
- 🛒 Prise de commande par le serveur avec panier dynamique
- 🔥 Écran cuisine temps réel avec suivi des plats
- 💳 Caisse et facturation multi-modes (espèces, carte, chèque, en ligne)
- 📦 Stock d'ingrédients avec décrémentation automatique et seuil d'alerte
- 🚚 Fournisseurs et commandes d'achat
- 📊 Tableau de bord manager avec KPI temps réel
- 💰 Module finances : recettes, dépenses, bénéfice (hebdo / mensuel / annuel)
- 🌐 Site public élégant avec réservation en ligne
- 🔐 Multi-rôles : manager, serveur, cuisine, caissier, client

## Installation rapide

```bash
# 1. Cloner dans WAMP
cd C:\wamp64\www
git clone https://github.com/StoneLady13/Campus_A.git restaurant

# 2. Importer la base
mysql -u root < restaurant/sql/restaurant.sql
mysql -u root < restaurant/sql/migration_finances.sql

# 3. Ouvrir dans le navigateur
http://localhost/restaurant/
```

## Comptes de démonstration (mot de passe : `password`)

| Rôle | Email |
|------|-------|
| Manager | manager@resto.com |
| Serveur | serveur@resto.com |
| Cuisine | cuisine@resto.com |
| Caissier | caissier@resto.com |
| Client | client@demo.com |

## Documentation

- **[RAPPORT.md](RAPPORT.md)** — Rapport de présentation (15 pages avec diagrammes UML)
- **[EXPLICATION_CODE.md](EXPLICATION_CODE.md)** — Documentation technique du code
- **[RAPPORT.pdf](RAPPORT.pdf)** — Version PDF du rapport
- **[EXPLICATION_CODE.pdf](EXPLICATION_CODE.pdf)** — Version PDF de la documentation

## Génération des PDF

```bash
npm install
node tools/md-to-pdf.js
```

## Stack technique

- **Backend** : PHP 8 (procédural structuré), PDO MySQL
- **Frontend** : Bootstrap 5.3, Bootstrap Icons, Chart.js
- **Typographie** : Playfair Display + Inter (Google Fonts)
- **BDD** : MySQL 5.7+ / MariaDB 10+
- **Serveur** : Apache (WAMP, XAMPP, MAMP, LAMP)

## Licence

Projet pédagogique.
