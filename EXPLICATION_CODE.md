# Explication du code — Le Gourmet

> Document technique destiné à comprendre **comment** l'application est codée, **pourquoi** chaque choix a été fait, et **où** intervenir pour ajouter une fonctionnalité.

---

## Table des matières

1. [Vue d'ensemble](#1-vue-densemble)
2. [Arborescence et conventions](#2-arborescence-et-conventions)
3. [Couche configuration (`config/`)](#3-couche-configuration)
4. [Fonctions utilitaires (`includes/functions.php`)](#4-fonctions-utilitaires)
5. [Authentification et contrôle d'accès (`includes/auth.php`)](#5-authentification)
6. [Header et footer dynamiques](#6-header-et-footer-dynamiques)
7. [Page d'entrée et redirection (`index.php`)](#7-redirection-selon-le-rôle)
8. [Module Authentification (`auth/`)](#8-module-authentification)
9. [Module Public (`public/`)](#9-module-public)
10. [Module Tables (`tables/`)](#10-module-tables)
11. [Module Menu (`menu/`)](#11-module-menu)
12. [Module Commandes (`commandes/`)](#12-module-commandes)
13. [Module Caisse (`caisse/`)](#13-module-caisse)
14. [Module Stock (`stock/`)](#14-module-stock)
15. [Module Fournisseurs (`fournisseurs/`)](#15-module-fournisseurs)
16. [Module Administration (`admin/`)](#16-module-administration)
17. [Front-end CSS (`assets/css/style.css`)](#17-front-end-css)
18. [Front-end JS (`assets/js/app.js`)](#18-front-end-js)
19. [Base de données (`sql/restaurant.sql`)](#19-base-de-données)
20. [Comment ajouter une nouvelle fonctionnalité ?](#20-ajouter-une-fonctionnalité)

---

## 1. Vue d'ensemble

L'application est écrite en **PHP procédural structuré**, sans framework. Chaque page PHP suit le même squelette :

```php
<?php
require_once __DIR__ . '/../config/config.php';   // 1. Charge la config + BD + helpers
require_once __DIR__ . '/../includes/auth.php';   // 2. Charge l'auth
require_role('manager');                          // 3. Contrôle d'accès

$data = $pdo->query("SELECT ...")->fetchAll();    // 4. Logique métier

require __DIR__ . '/../includes/header.php';      // 5. Affiche la sidebar
?>
<!-- 6. HTML de la page -->
<?php require __DIR__ . '/../includes/footer.php'; ?>
```

Cette structure rend chaque page **autonome**, **lisible** et **prévisible**.

---

## 2. Arborescence et conventions

```
restaurant/
├── config/                Connexion BD + constantes globales
│   ├── database.php       Connexion PDO
│   └── config.php         APP_NAME, APP_URL, CURRENCY, TVA_RATE...
├── includes/              Code mutualisé
│   ├── auth.php           Fonctions de session et contrôle d'accès
│   ├── functions.php      Helpers : format_prix, redirect, e, flash...
│   ├── header.php         Doctype + sidebar dynamique
│   └── footer.php         Bootstrap JS + app.js
├── auth/                  Login, register, logout
├── public/                Site vitrine sans authentification
├── tables/                Plan de salle + réservations
├── menu/                  Catégories + plats
├── commandes/             Création, suivi, écran cuisine
├── caisse/                Facturation et factures
├── stock/                 Ingrédients et mouvements
├── fournisseurs/          Annuaire et commandes d'achat
├── admin/                 Dashboard + gestion utilisateurs
├── assets/
│   ├── css/style.css      Design system premium
│   └── js/app.js          Micro-interactions
└── sql/restaurant.sql     Schéma + jeu de données démo
```

**Conventions de nommage** :
- Fichiers PHP en `snake_case` minuscule.
- Variables PHP en `$camelCase` ou `$snake_case` (cohérence locale au module).
- Pages CRUD : `index.php` (liste), `add.php` ou `nouvelle.php` (création), `edit.php` (édition), `view.php` (détail).
- Routes : structure dossier = URL (`/commandes/nouvelle.php`).

---

## 3. Couche configuration

### `config/database.php`

Établit la connexion PDO à MySQL avec trois options critiques :

```php
$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Exceptions sur erreur SQL
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // fetch() renvoie un tableau associatif
        PDO::ATTR_EMULATE_PREPARES => false,                // Vraies prepared statements MySQL
    ]
);
```

**Pourquoi `EMULATE_PREPARES => false` ?** Avec `true`, PDO simule les prepared statements en interne en concaténant les paramètres — ce qui annule partiellement la protection anti-injection. Avec `false`, le serveur MySQL prépare réellement la requête : c'est plus sûr et plus rapide pour les requêtes répétées.

### `config/config.php`

Définit les constantes globales et démarre la session :

```php
define('APP_NAME', 'Le Gourmet - Gestion Restaurant');
define('APP_URL',  'http://localhost/restaurant');
define('CURRENCY', '€');
define('TVA_RATE', 10.00);
define('TIMEZONE', 'Europe/Paris');

date_default_timezone_set(TIMEZONE);
session_start();

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
```

Charger ce fichier en début de chaque page garantit que la session, la BD et les helpers sont disponibles.

---

## 4. Fonctions utilitaires

Le fichier `includes/functions.php` fournit six fonctions transverses :

```php
format_prix($montant)       // 18.5 → "18,50 €"
format_date($date, $time)   // '2026-06-12' → "12/06/2026"
generer_numero($prefix)     // → "CMD-20260612-A4F2B"
redirect($path)             // header Location + exit
flash($key, $message)       // Messages flash entre redirections
e($val)                     // htmlspecialchars échappement HTML
badge_statut($statut)       // Génère un <span class="badge bg-xxx">
role_label($role)           // 'manager' → 'Manager'
```

### Le helper `e()` est central

Toutes les variables affichées dans le HTML passent par `e()` :

```php
<h1><?= e($plat['nom']) ?></h1>
```

C'est l'arme principale contre les attaques **XSS**. Une seule omission peut compromettre le site. Convention : **toujours** entourer toute donnée dynamique par `e()`.

### Le système `flash()`

Les messages temporaires entre deux pages (après un POST + redirect) utilisent un mini-système maison :

```php
// Page A (POST) — on enregistre :
flash('success', 'Commande créée.');
redirect('commandes/view.php?id='.$id);

// Page B (header.php) — on récupère et on affiche une seule fois :
if ($msg = flash('success')) {
    echo '<div class="alert alert-success">'.e($msg).'</div>';
}
```

Le `unset()` interne garantit qu'un message ne s'affiche jamais deux fois.

---

## 5. Authentification

Le fichier `includes/auth.php` expose quatre fonctions :

```php
user()                  // Retourne le tableau utilisateur ou null
is_logged()             // bool : session active ?
require_login()         // Redirige vers login si non connecté
has_role(...$roles)     // bool : l'utilisateur a-t-il l'un de ces rôles ?
require_role(...$roles) // Si non → 403 Forbidden + die
```

### Exemple d'usage

```php
require_once __DIR__ . '/../includes/auth.php';
require_role('manager', 'serveur');     // Page accessible UNIQUEMENT à ces deux rôles
```

### Pourquoi un `die()` plutôt qu'un redirect ?

En cas d'accès interdit, l'application répond avec un **403 HTTP** et un message clair. Un redirect cacherait le problème et compliquerait le debug. Le `die()` interrompt l'exécution immédiatement, ce qui évite toute fuite de données par exécution accidentelle de la suite du script.

---

## 6. Header et footer dynamiques

### `includes/header.php`

Ce fichier construit la **sidebar adaptative** : il connaît un tableau `$menu` indexé par rôle, et n'affiche que les liens autorisés pour l'utilisateur courant.

```php
$menu = [
    'manager' => [
        ['Dashboard', 'admin/dashboard.php', 'speedometer2'],
        ['Tables',    'tables/index.php',    'grid-3x3-gap'],
        // ...
    ],
    'serveur' => [
        ['Tables', 'tables/index.php', 'grid-3x3-gap'],
        // ...
    ],
    // etc.
];
$items = $menu[ user()['role'] ] ?? [];
```

La détection de l'élément actif se fait par comparaison de fichier :

```php
$current = basename($_SERVER['PHP_SELF']);
class="<?= $current === basename($it[1]) ? 'active' : '' ?>"
```

C'est le helper qui pose les `<link rel="stylesheet">` (Google Fonts, Bootstrap, Bootstrap Icons, style.css) et qui injecte les messages flash en haut du `<main>`.

### `includes/footer.php`

Très court — il ferme le `<main>` et inclut `bootstrap.bundle.min.js` + `app.js`. Indispensable pour que les modales, dropdowns et micro-interactions fonctionnent.

---

## 7. Redirection selon le rôle

`index.php` à la racine ne contient pas de page — il **redirige l'utilisateur vers son tableau de bord adapté** dès qu'il est connecté :

```php
$role = user()['role'];
$home = [
    'manager'  => 'admin/dashboard.php',
    'serveur'  => 'tables/index.php',
    'cuisine'  => 'commandes/cuisine.php',
    'caissier' => 'caisse/index.php',
    'client'   => 'public/menu.php',
];
redirect($home[$role] ?? 'auth/login.php');
```

Cette logique simple évite de présenter un menu d'accueil générique : chaque rôle arrive directement sur son poste de travail.

---

## 8. Module Authentification

### `auth/login.php`

Vérifie l'email et le mot de passe :

```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND actif = 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($pwd, $user['password'])) {
    unset($user['password']);          // ← on retire le hash avant de stocker
    $_SESSION['user'] = $user;
    flash('success', 'Bienvenue ' . $user['prenom'] . ' !');
    redirect('index.php');
}
```

**`password_verify()`** utilise un algorithme à temps constant : il met le même temps à répondre quel que soit le mot de passe testé, ce qui évite les attaques par chronométrage.

### `auth/register.php`

Création d'un compte **client** uniquement (les autres rôles sont créés par le manager) :

```php
$hash = password_hash($pwd, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (...) VALUES (?,?,?,?,'client',?)")
    ->execute([$nom, $prenom, $email, $hash, $tel]);
```

### `auth/logout.php`

Détruit la session et redirige vers le login.

---

## 9. Module Public

Quatre pages **accessibles sans authentification** :

| Page | Rôle |
|------|------|
| `public/index.php` | Page d'accueil avec hero photo et CTA |
| `public/menu.php` | Carte du restaurant en lecture seule |
| `public/reservation.php` | Formulaire de demande de réservation |
| `public/mes_reservations.php` | Historique du client (nécessite auth) |

### Particularité de `reservation.php`

Le client n'est **pas obligé de se connecter** pour réserver — c'est un choix UX. Si l'utilisateur est connecté, son `id` est lié à la réservation ; sinon, seul son `nom_client` est conservé.

```php
$clientId = $_SESSION['user']['id'] ?? null;
$pdo->prepare("INSERT INTO reservations (client_id, nom_client, ...) VALUES (?,?,...)")
    ->execute([$clientId, $nom, ...]);
```

---

## 10. Module Tables

### `tables/index.php` — Plan de salle

Vue principale du serveur. Affiche les tables sous forme de **carrés colorés** :
- Vert = libre
- Rouge = occupée (avec pulse animé)
- Doré = réservée
- Gris = hors service

Le rendu HTML est minimaliste car tout le style (gradients, ombres, animations) est dans la classe CSS `.table-resto.libre` etc.

### `tables/reservations.php`

Liste les demandes de réservation avec actions de changement de statut (confirmer / annuler / terminer).

### `tables/reservation_new.php`

Permet au manager ou au serveur de créer une réservation directement depuis la salle (sans passer par le formulaire client).

---

## 11. Module Menu

### `menu/index.php`

Liste les plats groupés par catégorie. Pour chaque plat affiche le prix, le temps de préparation et l'état (disponible / indisponible). Le manager peut cliquer pour éditer ou ajouter.

### `menu/categories.php`

CRUD simple sur les catégories. La colonne `ordre` permet de contrôler l'ordre d'affichage dans la carte publique.

### `menu/add_plat.php` et `edit_plat.php`

Formulaires CRUD pour les plats. La désactivation d'un plat (`disponible = 0`) le retire de la carte publique et de la prise de commande, **sans** le supprimer — ce qui préserve l'historique des commandes passées.

---

## 12. Module Commandes

C'est le module **le plus important** car il orchestre la chaîne de valeur.

### `commandes/nouvelle.php` — Cœur de la prise de commande

Cette page combine PHP côté serveur et JavaScript côté client.

**Côté client (JS)** : un panier dynamique se construit en cliquant sur les plats. Le calcul du sous-total, de la TVA et du total est instantané :

```javascript
function addPlat(id, nom, prix) {
    const existing = panier.find(p => p.id===id);
    if (existing) existing.quantite++;
    else panier.push({id, nom, prix, quantite:1});
    render();
}
function render() {
    const sub = panier.reduce((s,p)=>s+p.prix*p.quantite, 0);
    const tva = sub * TVA / 100;
    // affiche dans le DOM + sérialise dans un input hidden
    document.getElementById('items-input').value = JSON.stringify(panier);
}
```

À la soumission, le formulaire envoie `items` (JSON), `table_id`, `type` et `notes`.

**Côté serveur** : transaction atomique :

```php
$pdo->beginTransaction();

// 1. Calcul total
$sousTotal = array_sum(array_map(fn($it) => $it['prix']*$it['quantite'], $items));
$tva       = round($sousTotal * (TVA_RATE/100), 2);
$total     = $sousTotal + $tva;

// 2. Insertion commande
$stmt = $pdo->prepare("INSERT INTO commandes (...) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->execute([$numero, $tableId, user()['id'], $type, 'en_attente', $sousTotal, $tva, $total, $notes]);
$cmdId = $pdo->lastInsertId();

// 3. Insertion des lignes + décrémentation stock
foreach ($items as $it) {
    $pdo->prepare("INSERT INTO commande_items ...")->execute([...]);

    // Décrémente chaque ingrédient de la recette
    foreach ($recetteIngredients as $ing) {
        $qte = $ing['quantite'] * $it['quantite'];
        $pdo->prepare("UPDATE ingredients SET quantite_stock = GREATEST(0, quantite_stock - ?) WHERE id=?")
            ->execute([$qte, $ing['ingredient_id']]);
        $pdo->prepare("INSERT INTO mouvements_stock ...")->execute([...]);
    }
}

// 4. Occupation de la table
$pdo->prepare("UPDATE tables_resto SET statut='occupee' WHERE id=?")->execute([$tableId]);

$pdo->commit();
```

Si **n'importe quelle** étape échoue, le `catch` déclenche un `rollBack()` qui annule **toutes** les modifications. La base reste dans un état cohérent.

### `commandes/cuisine.php` — Écran cuisine

Vue listant les commandes `en_attente` et `en_preparation`. Pour chaque ligne, le cuisinier peut cliquer pour faire passer le statut au suivant :

```php
$pdo->prepare("UPDATE commande_items SET statut=? WHERE id=?")->execute([$statut, $itemId]);

// Si toutes les lignes sont prêtes → la commande passe à 'prete'
$countPending = $pdo->prepare(
    "SELECT COUNT(*) FROM commande_items
     WHERE commande_id=? AND statut IN ('en_attente','en_preparation')"
);
$countPending->execute([$cmdId]);
if ($countPending->fetchColumn() == 0) {
    $pdo->prepare("UPDATE commandes SET statut='prete' WHERE id=? AND statut!='payee'")->execute([$cmdId]);
}
```

### `commandes/index.php` et `view.php`

Liste filtrée par statut et affichage détaillé d'une commande.

---

## 13. Module Caisse

### `caisse/index.php`

Liste les commandes prêtes à encaisser (statut `servie` ou `prete`).

### `caisse/facturer.php` — Encaissement

Reçoit l'`id` de la commande, affiche le détail et un formulaire avec mode de paiement et remise éventuelle. À la validation :

```php
$totalFinal = max(0, $c['total'] - $remise);
$numFact    = generer_numero('FAC');     // FAC-AAAAMMJJ-XXXXX

$pdo->beginTransaction();
$pdo->prepare("INSERT INTO factures (numero_facture, commande_id, montant_ht, ...) VALUES (...)")
    ->execute([$numFact, $id, $c['sous_total'], $c['tva'], TVA_RATE, $remise, $totalFinal, user()['id']]);
$factId = $pdo->lastInsertId();

$pdo->prepare("INSERT INTO paiements (facture_id, mode, montant, reference) VALUES (?,?,?,?)")
    ->execute([$factId, $_POST['mode'], $totalFinal, $_POST['reference']]);

$pdo->prepare("UPDATE commandes SET statut='payee' WHERE id=?")->execute([$id]);
$pdo->prepare("UPDATE tables_resto SET statut='libre' WHERE id=?")->execute([$c['table_id']]);

$pdo->commit();
redirect('caisse/facture.php?id='.$factId);
```

### `caisse/facture.php`

Affiche la facture imprimable. Le CSS contient une section `@media print` qui adapte le rendu : sidebar masquée, bordures sobres, en-tête avec liseré doré.

### `caisse/factures.php`

Historique des factures du caissier ou du manager, filtrable par date.

---

## 14. Module Stock

### `stock/index.php`

Liste tous les ingrédients avec leur quantité actuelle, leur seuil d'alerte et leur statut visuel (rouge si en dessous du seuil).

### `stock/mouvements.php`

Permet de :
- Enregistrer une **entrée** (réception fournisseur).
- Enregistrer une **sortie** (perte, casse).
- Faire un **ajustement** (inventaire physique).

Chaque opération est tracée dans la table `mouvements_stock` avec son auteur, sa raison et son horodatage. C'est le **journal d'audit** du stock.

---

## 15. Module Fournisseurs

### `fournisseurs/index.php`

Annuaire des fournisseurs avec CRUD.

### `fournisseurs/commande_new.php`

Formulaire de passation d'une commande d'achat. À la livraison, le manager change le statut à `livree`, ce qui crédite automatiquement le stock.

### `fournisseurs/commandes.php`

Historique des bons de commande émis.

---

## 16. Module Administration

### `admin/dashboard.php` — Le tableau de bord manager

C'est la page **la plus dense en SQL**. Elle exécute 7 requêtes pour calculer les indicateurs :

```php
$jour      = "SELECT COUNT(*), SUM(montant_total) FROM factures WHERE DATE(created_at)=CURDATE()";
$mois      = "SELECT ... WHERE MONTH(created_at)=MONTH(CURDATE())";
$cmdEnCours = "SELECT COUNT(*) FROM commandes WHERE statut IN ('en_attente','en_preparation','prete','servie')";
$resaJour  = "SELECT COUNT(*) FROM reservations WHERE date_reservation=CURDATE() AND statut IN ('en_attente','confirmee')";
$alertes   = "SELECT COUNT(*) FROM ingredients WHERE quantite_stock <= seuil_alerte";
$topPlats  = "SELECT p.nom, SUM(ci.quantite) FROM commande_items ci JOIN plats p ... GROUP BY p.id ORDER BY total DESC LIMIT 5";
$ca7j      = "SELECT DATE(created_at), SUM(montant_total) FROM factures WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(...)";
```

Le graphique Chart.js consomme `$ca7j` :

```javascript
new Chart(ctx, {
    type: 'line',
    data: { labels: ..., datasets: [{ data: ..., borderColor: '#8b4513', ... }] },
    options: { responsive: true, ... }
});
```

### `admin/users.php`

CRUD des comptes utilisateurs avec changement de rôle et activation/désactivation.

---

## 17. Front-end CSS

`assets/css/style.css` est un **design system complet** d'environ 900 lignes, organisé en sections.

### Variables CSS (custom properties)

Toutes les couleurs, ombres, rayons et durées sont des variables. Changer la palette = modifier les variables :

```css
:root {
    --ink:    #1a1410;
    --gold:   #c9a961;
    --brick:  #8b4513;
    --shadow: 0 4px 6px rgba(26,20,16,0.04), 0 10px 24px rgba(26,20,16,0.08);
    --ease:   cubic-bezier(0.4, 0, 0.2, 1);
}
```

### Couches de styles

1. **Reset & base** : box-sizing, scrollbar, sélection, typo, focus visible.
2. **Animations** : keyframes (`fadeIn`, `shimmer`, `pulse`, `ringGlow`) + classes utilitaires.
3. **Sidebar** : dégradé sombre avec accents dorés, avatar avec point de présence, barre dorée glow sur l'item actif.
4. **Cards & boutons** : ombres en couches, gradients, hover translateY.
5. **Tables resto** : carrés colorés avec gradients + animations.
6. **Public** : nav backdrop-blur, hero photo full-screen, menu papier stylisé.
7. **Login** : box centrée avec fond photo flou + liseré doré.
8. **Composants Bootstrap rebrandés** : badges, alerts, modals, dropdowns, pagination, tabs.
9. **Empty states + skeleton loaders + spinner + toast**.
10. **Print** : factures A4 (masque sidebar/boutons, bordures sobres).
11. **Responsive** : 3 breakpoints + sidebar drawer mobile.

### Accessibilité

```css
*:focus-visible {
    box-shadow: 0 0 0 3px rgba(201,169,97,0.25);
}
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
```

---

## 18. Front-end JS

`assets/js/app.js` orchestre toutes les micro-interactions :

### Auto-dismiss des alertes

```javascript
setTimeout(() => {
    document.querySelectorAll('.alert-dismissible').forEach(a => {
        bootstrap.Alert.getOrCreateInstance(a).close();
    });
}, 5000);
```

### Confirmation de suppression déclarative

```html
<a href="..." data-confirm="Supprimer ce plat ?">Supprimer</a>
```

```javascript
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
});
```

### Sidebar mobile (hamburger + backdrop)

Crée dynamiquement le bouton et le backdrop en mobile, et les supprime au-delà de 768 px.

### Public nav scrollé

Ajoute la classe `.scrolled` quand l'utilisateur descend de 30 px, ce qui active une transition CSS (ombre + fond plus opaque).

### Reveal au scroll (IntersectionObserver)

```javascript
const io = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            io.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.stat-card, .feature-card, .plat-card').forEach(el => {
    el.classList.add('reveal');
    io.observe(el);
});
```

### Animation des chiffres (count-up)

Sur les KPI du dashboard, le chiffre monte de 0 à sa valeur cible avec un easing cubique sur 900 ms. Le formatage français (séparateur de milliers) est appliqué à chaque frame.

### Spinner de soumission

Tout bouton submit affiche `<span class="spinner"></span>` pendant la requête et redevient cliquable après 8 s si pas de réponse.

### Toast API globale

```javascript
toast('Commande créée', 'success');  // ou 'error', 'warning', 'info'
```

Crée dynamiquement un toast en haut à droite qui s'auto-détruit après 4 s.

---

## 19. Base de données

Le fichier `sql/restaurant.sql` est **idempotent** : il peut être exécuté plusieurs fois sans erreur grâce aux `DROP TABLE IF EXISTS` au début.

### Structure en 14 tables

```
users                          → utilisateurs multi-rôles
tables_resto                   → tables physiques
reservations                   → réservations client
categories                     → catégories du menu
plats                          → catalogue
commandes                      → commandes émises
commande_items                 → lignes de commande
factures                       → factures émises
paiements                      → encaissements
ingredients                    → stock matières premières
plat_ingredient                → recette (M↔N)
mouvements_stock               → journal des variations
fournisseurs                   → annuaire
commandes_fournisseurs         → bons d'achat
commande_fournisseur_items     → lignes d'achat
```

### Choix d'intégrité

- Toutes les tables sont en `InnoDB` (transactions + FK).
- Charset `utf8mb4_unicode_ci` (support emoji + accents corrects).
- `ON DELETE CASCADE` sur les enfants forts (`commande_items`, `paiements`).
- `ON DELETE SET NULL` sur les enfants faibles (`serveur_id`, `caissier_id`) pour préserver l'historique.
- `ENUM` partout où les valeurs sont contraintes (statuts, rôles, modes).

### Données de démonstration

À la fin du fichier, 250 lignes d'`INSERT` peuplent la base avec :
- 5 utilisateurs (un par rôle, mot de passe `password`)
- 8 tables avec différents emplacements
- 5 catégories et 17 plats
- 4 fournisseurs et 18 ingrédients
- 1 commande et 2 réservations d'exemple

---

## 20. Ajouter une fonctionnalité

### Cas 1 — Ajouter une page liste pour un nouveau domaine

1. Créer un dossier dans la racine (ex. `evenements/`).
2. Copier la structure de `tables/index.php` :
   ```php
   <?php
   require_once __DIR__ . '/../config/config.php';
   require_once __DIR__ . '/../includes/auth.php';
   require_role('manager');
   $items = $pdo->query("SELECT * FROM evenements")->fetchAll();
   require __DIR__ . '/../includes/header.php';
   ?>
   <div class="page-header"><h1><i class="bi bi-calendar-event"></i> Événements</h1></div>
   <div class="card p-4">
       <table class="table">...</table>
   </div>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
   ```
3. Ajouter le lien dans la sidebar (`includes/header.php`, tableau `$menu`).

### Cas 2 — Ajouter un statut à une commande

1. Modifier l'ENUM dans `sql/restaurant.sql` :
   ```sql
   statut ENUM('en_attente','en_preparation','prete','servie','payee','annulee','remboursee')
   ```
2. Ajouter la couleur dans `badge_statut()` (`includes/functions.php`) :
   ```php
   'remboursee' => 'warning',
   ```
3. Ajouter la transition logique dans le code qui pilote ce statut.

### Cas 3 — Ajouter une nouvelle couleur au design

1. Définir une variable dans `:root` de `style.css` :
   ```css
   --turquoise: #2bb39e;
   ```
2. L'utiliser partout via `var(--turquoise)`.
3. Pour la rendre dynamique (ex. switch dark/light mode), surcharger `:root` dans un sélecteur `[data-theme="dark"]`.

### Cas 4 — Ajouter un rôle

1. Élargir l'`ENUM('manager','serveur','cuisine','caissier','client','livreur')` dans la BD.
2. Ajouter une entrée dans le tableau `$menu` (`header.php`).
3. Ajouter une entrée dans `role_label()` (`functions.php`).
4. Ajouter une redirection dans `index.php` à la racine.
5. Sécuriser les pages concernées avec `require_role('livreur', 'manager')`.

---

*Fin du document d'explication du code.*
