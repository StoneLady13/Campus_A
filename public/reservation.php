<?php
require_once __DIR__ . '/../config/config.php';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $nom = trim($_POST['nom_client'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $date = $_POST['date_reservation'] ?? '';
    $heure = $_POST['heure_reservation'] ?? '';
    $nb = (int)($_POST['nb_personnes'] ?? 0);

    if (!$nom || !$tel || !$date || !$heure || $nb<1) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (strtotime($date) < strtotime(date('Y-m-d'))) {
        $error = 'La date doit être future.';
    } else {
        $clientId = $_SESSION['user']['id'] ?? null;
        $pdo->prepare("INSERT INTO reservations (client_id, nom_client, telephone, email, date_reservation, heure_reservation, nb_personnes, statut, notes) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$clientId, $nom, $tel, $email, $date, $heure, $nb, 'en_attente', $_POST['notes'] ?? '']);
        $success = 'Votre demande de réservation a été enregistrée ! Nous vous contacterons rapidement pour confirmation.';
    }
}
$u = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver une table — <?= e(APP_NAME) ?></title>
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
        <?php if ($u): ?><a href="<?= APP_URL ?>/public/mes_reservations.php">Mes réservations</a><a href="<?= APP_URL ?>/auth/logout.php">Déconnexion</a>
        <?php else: ?><a href="<?= APP_URL ?>/auth/login.php">Se connecter</a><?php endif; ?>
    </div>
</nav>

<section style="padding:80px 20px; background:var(--bg-main); min-height:80vh">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="section-title" style="margin-bottom:36px">
                    <span class="eyebrow">Réservation</span>
                    <h2>Réserver votre table</h2>
                    <div class="divider-gold"></div>
                </div>

                <div class="card p-4" style="padding:40px !important">
                    <?php if ($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i>&nbsp; <?= e($error) ?></div><?php endif; ?>
                    <?php if ($success): ?>
                        <div class="text-center py-4">
                            <div style="font-size:3.5rem; color:var(--gold); margin-bottom:18px"><i class="bi bi-check-circle"></i></div>
                            <h3 class="font-serif" style="color:var(--ink); margin-bottom:14px">Merci !</h3>
                            <p style="color:var(--text-muted); margin-bottom:28px"><?= e($success) ?></p>
                            <a href="<?= APP_URL ?>/public/index.php" class="btn btn-primary">Retour à l'accueil</a>
                        </div>
                    <?php else: ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Nom complet *</label><input name="nom_client" class="form-control" required value="<?= e($u['prenom'].' '.$u['nom'] ?? '') ?>"></div>
                            <div class="col-md-6 mb-3"><label>Téléphone *</label><input name="telephone" class="form-control" required value="<?= e($u['telephone'] ?? '') ?>"></div>
                        </div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($u['email'] ?? '') ?>"></div>
                        <div class="row">
                            <div class="col-md-4 mb-3"><label>Date *</label><input type="date" name="date_reservation" class="form-control" required min="<?= date('Y-m-d') ?>"></div>
                            <div class="col-md-4 mb-3"><label>Heure *</label>
                                <select name="heure_reservation" class="form-select" required>
                                    <option value="">—</option>
                                    <?php foreach (['12:00','12:30','13:00','13:30','14:00','19:00','19:30','20:00','20:30','21:00','21:30'] as $h): ?>
                                        <option value="<?= $h ?>"><?= $h ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3"><label>Personnes *</label>
                                <select name="nb_personnes" class="form-select" required>
                                    <?php for ($n=1;$n<=12;$n++): ?><option value="<?= $n ?>"><?= $n ?></option><?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4"><label>Notes (allergies, occasion spéciale...)</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                        <button class="btn btn-primary w-100 btn-lg"><i class="bi bi-calendar-heart"></i>&nbsp; Demander une réservation</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="public-footer">
    <h5>Le Gourmet</h5>
    <p class="small">&copy; <?= date('Y') ?> Le Gourmet</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body></html>
