<?php
require_once __DIR__ . '/auth.php';
require_login();
$u = user();
$role = $u['role'];

$menu = [
    'manager' => [
        ['Dashboard', 'admin/dashboard.php', 'speedometer2'],
        ['Tables', 'tables/index.php', 'grid-3x3-gap'],
        ['Réservations', 'tables/reservations.php', 'calendar-check'],
        ['Menu', 'menu/index.php', 'card-list'],
        ['Commandes', 'commandes/index.php', 'receipt'],
        ['Caisse', 'caisse/index.php', 'cash-stack'],
        ['Finances', 'finances/index.php', 'graph-up-arrow'],
        ['Stock', 'stock/index.php', 'box-seam'],
        ['Fournisseurs', 'fournisseurs/index.php', 'truck'],
        ['Utilisateurs', 'admin/users.php', 'people'],
    ],
    'serveur' => [
        ['Tables', 'tables/index.php', 'grid-3x3-gap'],
        ['Nouvelle commande', 'commandes/nouvelle.php', 'plus-circle'],
        ['Mes commandes', 'commandes/index.php', 'receipt'],
        ['Réservations', 'tables/reservations.php', 'calendar-check'],
    ],
    'cuisine' => [
        ['Ecran cuisine', 'commandes/cuisine.php', 'fire'],
        ['Stock', 'stock/index.php', 'box-seam'],
    ],
    'caissier' => [
        ['Caisse', 'caisse/index.php', 'cash-stack'],
        ['Factures', 'caisse/factures.php', 'receipt-cutoff'],
        ['Commandes', 'commandes/index.php', 'list-check'],
    ],
    'client' => [
        ['Menu', 'public/menu.php', 'card-list'],
        ['Réserver', 'public/reservation.php', 'calendar-plus'],
        ['Mes réservations', 'public/mes_reservations.php', 'calendar-check'],
    ],
];
$items = $menu[$role] ?? [];
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-shop"></i>
            <span>Le Gourmet</span>
        </div>
        <div class="sidebar-user">
            <div class="avatar"><?= strtoupper(substr($u['prenom'],0,1).substr($u['nom'],0,1)) ?></div>
            <div>
                <div class="fw-bold"><?= e($u['prenom'].' '.$u['nom']) ?></div>
                <small class="text-muted"><?= e(role_label($u['role'])) ?></small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($items as $it): ?>
                <a href="<?= APP_URL ?>/<?= $it[1] ?>" class="<?= $current === basename($it[1]) ? 'active' : '' ?>">
                    <i class="bi bi-<?= $it[2] ?>"></i> <?= e($it[0]) ?>
                </a>
            <?php endforeach; ?>
            <a href="<?= APP_URL ?>/auth/logout.php" class="logout">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </nav>
    </aside>
    <main class="main-content">
        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= e($msg) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?= e($msg) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
