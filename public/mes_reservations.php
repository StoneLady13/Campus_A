<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$u = user();
$reservations = $pdo->prepare("SELECT r.*, t.numero as table_num FROM reservations r LEFT JOIN tables_resto t ON r.table_id=t.id WHERE client_id=? OR email=? ORDER BY date_reservation DESC, heure_reservation DESC");
$reservations->execute([$u['id'], $u['email']]);
$reservations = $reservations->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réservations — <?= e(APP_NAME) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="public-nav">
    <a href="<?= APP_URL ?>/public/index.php" class="brand"><i class="bi bi-cup-hot-fill"></i> Le Gourmet</a>
    <div>
        <a href="<?= APP_URL ?>/public/menu.php">Notre menu</a>
        <a href="<?= APP_URL ?>/public/reservation.php">Réserver</a>
        <a href="<?= APP_URL ?>/auth/logout.php">Déconnexion</a>
    </div>
</nav>

<div class="container py-5" style="max-width:880px">
    <div class="section-title" style="margin-bottom:36px">
        <span class="eyebrow">Mon compte</span>
        <h2>Mes réservations</h2>
        <div class="divider-gold"></div>
    </div>
    <?php if (!$reservations): ?>
        <div class="card p-4 text-center">
            <p class="text-muted">Vous n'avez pas encore de réservation.</p>
            <a href="reservation.php" class="btn btn-primary mt-2">Réserver une table</a>
        </div>
    <?php else: ?>
        <?php foreach ($reservations as $r): ?>
            <div class="card p-3 mb-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5><?= format_date($r['date_reservation']) ?> à <?= substr($r['heure_reservation'],0,5) ?></h5>
                        <p class="mb-1"><i class="bi bi-people"></i> <?= $r['nb_personnes'] ?> personnes</p>
                        <?php if ($r['table_num']): ?><p class="mb-1"><i class="bi bi-grid"></i> Table T<?= $r['table_num'] ?></p><?php endif; ?>
                        <?php if ($r['notes']): ?><p class="text-muted small"><?= e($r['notes']) ?></p><?php endif; ?>
                    </div>
                    <div><?= badge_statut($r['statut']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body></html>
