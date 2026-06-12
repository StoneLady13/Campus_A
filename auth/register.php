<?php
require_once __DIR__ . '/../config/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$nom || !$prenom || !$email || !$pwd) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif ($pwd !== $confirm) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($pwd) < 6) {
        $error = 'Le mot de passe doit faire au moins 6 caractères.';
    } else {
        $exist = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $exist->execute([$email]);
        if ($exist->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (nom,prenom,email,password,role,telephone) VALUES (?,?,?,?,'client',?)")
                ->execute([$nom, $prenom, $email, $hash, $tel]);
            flash('success', 'Compte créé ! Vous pouvez vous connecter.');
            redirect('auth/login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription — <?= e(APP_NAME) ?></title>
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
        <h2>Créer un compte</h2>
        <p class="text-center text-muted" style="margin-bottom:28px; font-size:0.9rem">Pour réserver une table ou commander en ligne</p>

        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <form method="POST">
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Prénom *</label>
                    <input type="text" name="prenom" class="form-control" required value="<?= e($_POST['prenom'] ?? '') ?>">
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($_POST['nom'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="telephone" class="form-control" value="<?= e($_POST['telephone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirmation *</label>
                <input type="password" name="confirm" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100 btn-lg">Créer mon compte</button>
        </form>
        <p class="text-center mt-4 small"><a href="<?= APP_URL ?>/auth/login.php">Déjà inscrit ? Se connecter</a></p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
