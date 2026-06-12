<?php
require_once __DIR__ . '/../config/config.php';
$categories = $pdo->query("SELECT * FROM categories WHERE actif=1 ORDER BY ordre")->fetchAll();
$plats = $pdo->query("SELECT * FROM plats WHERE disponible=1 ORDER BY nom")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre carte — <?= e(APP_NAME) ?></title>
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
        <?php if (isset($_SESSION['user'])): ?>
            <a href="<?= APP_URL ?>/public/mes_reservations.php">Mes réservations</a>
            <a href="<?= APP_URL ?>/auth/logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/auth/login.php">Se connecter</a>
        <?php endif; ?>
    </div>
</nav>

<section class="public-menu-section">
    <div class="container" style="max-width:900px">
        <div class="section-title">
            <span class="eyebrow">La carte</span>
            <h2>Nos suggestions du moment</h2>
            <div class="divider-gold"></div>
            <p style="color:var(--text-muted); max-width:560px; margin:18px auto 0">Une sélection de plats préparés avec passion, mettant à l'honneur le terroir et les saisons.</p>
        </div>

        <?php foreach ($categories as $cat):
            $platsCat = array_filter($plats, fn($p)=>$p['categorie_id']==$cat['id']);
            if (!$platsCat) continue;
        ?>
            <div class="menu-category">
                <h3 class="menu-category-title"><?= e($cat['nom']) ?></h3>
                <div class="row">
                    <?php foreach ($platsCat as $p): ?>
                        <div class="col-12">
                            <div class="menu-item">
                                <div>
                                    <h5><?= e($p['nom']) ?></h5>
                                    <p><?= e($p['description']) ?></p>
                                </div>
                                <div class="price"><?= format_prix($p['prix']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="text-center mt-5 pt-4">
            <a href="reservation.php" class="btn btn-primary btn-lg"><i class="bi bi-calendar-heart"></i>&nbsp; Réserver une table</a>
        </div>
    </div>
</section>

<footer class="public-footer">
    <h5>Le Gourmet</h5>
    <p>12, rue des Saveurs — 75001 Paris</p>
    <p class="small">&copy; <?= date('Y') ?> Le Gourmet</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body></html>
