<?php require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?> — Restaurant Gastronomique</title>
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

<section class="hero">
    <div class="hero-content">
        <div class="hero-tagline">Depuis 1987 — Cuisine d'auteur</div>
        <h1>L'art de la table <em>à la française</em></h1>
        <p class="lead">Une cuisine raffinée, des produits d'exception, une ambiance chaleureuse au cœur d'un cadre intimiste.</p>
        <div class="hero-actions">
            <a href="<?= APP_URL ?>/public/reservation.php" class="btn btn-accent btn-lg"><i class="bi bi-calendar-plus"></i>&nbsp; Réserver une table</a>
            <a href="<?= APP_URL ?>/public/menu.php" class="btn btn-outline-light btn-lg"><i class="bi bi-journal-text"></i>&nbsp; Découvrir le menu</a>
        </div>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Notre maison</span>
            <h2>Une expérience d'exception</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-egg-fried"></i></div>
                    <h4>Cuisine d'auteur</h4>
                    <p>Recettes maison sublimées par notre chef étoilé, alliant tradition et créativité.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-flower2"></i></div>
                    <h4>Produits frais</h4>
                    <p>Sélection rigoureuse chez nos producteurs et maraîchers locaux, au fil des saisons.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-stars"></i></div>
                    <h4>Service raffiné</h4>
                    <p>Une équipe attentive et passionnée pour faire de votre venue un moment inoubliable.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="padding:90px 20px; background:var(--bg-main);">
    <div class="container text-center" style="max-width:760px">
        <span class="eyebrow" style="color:var(--brick); font-size:0.82rem; text-transform:uppercase; letter-spacing:0.35em; font-weight:600; display:block; margin-bottom:14px">Réservation</span>
        <h2 class="font-serif" style="font-size:2.6rem; color:var(--ink); margin-bottom:20px">Une table vous attend</h2>
        <p style="color:var(--text-muted); font-size:1.08rem; margin-bottom:32px">Réservez en quelques clics et laissez-nous prendre soin du reste. Nos équipes vous confirmeront rapidement votre venue.</p>
        <a href="<?= APP_URL ?>/public/reservation.php" class="btn btn-primary btn-lg"><i class="bi bi-calendar-heart"></i>&nbsp; Réserver maintenant</a>
    </div>
</section>

<footer class="public-footer">
    <h5>Le Gourmet</h5>
    <p>12, rue des Saveurs — 75001 Paris</p>
    <p><i class="bi bi-telephone"></i>&nbsp; 01 23 45 67 89 &nbsp;·&nbsp; <i class="bi bi-envelope"></i>&nbsp; contact@legourmet.fr</p>
    <p class="small">&copy; <?= date('Y') ?> Le Gourmet — Tous droits réservés</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body></html>
