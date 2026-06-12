<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['user'])) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND actif = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pwd, $user['password'])) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('success', 'Bienvenue ' . $user['prenom'] . ' !');
        redirect('index.php');
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — <?= e(APP_NAME) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <div class="text-center mb-4">
            <i class="bi bi-cup-hot-fill"></i>
        </div>
        <h2>Le Gourmet</h2>
        <p class="text-center text-muted" style="margin-bottom:28px; font-size:0.9rem; letter-spacing:0.05em">Bienvenue dans votre espace</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100 btn-lg">Se connecter</button>
        </form>

        <hr>
        <p class="text-center small text-muted mb-2"><strong style="color:var(--ink)">Comptes de démonstration</strong> &nbsp;·&nbsp; mot de passe : <code>password</code></p>
        <ul class="small text-muted">
            <li><strong>manager@resto.com</strong> — Manager</li>
            <li><strong>serveur@resto.com</strong> — Serveur</li>
            <li><strong>cuisine@resto.com</strong> — Cuisine</li>
            <li><strong>caissier@resto.com</strong> — Caissier</li>
            <li><strong>client@demo.com</strong> — Client</li>
        </ul>
        <p class="text-center mt-3 small"><a href="<?= APP_URL ?>/auth/register.php">Créer un compte</a> &nbsp;·&nbsp; <a href="<?= APP_URL ?>/public/index.php">Site public</a></p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
