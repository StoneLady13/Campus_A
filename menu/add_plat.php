<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$cats = $pdo->query("SELECT * FROM categories WHERE actif=1 ORDER BY ordre")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("INSERT INTO plats (categorie_id, nom, description, prix, temps_preparation, disponible) VALUES (?,?,?,?,?,?)")
        ->execute([
            $_POST['categorie_id'], $_POST['nom'], $_POST['description'],
            $_POST['prix'], $_POST['temps_preparation'], !empty($_POST['disponible'])?1:0
        ]);
    flash('success','Plat ajouté.');
    redirect('menu/index.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Nouveau plat</h1></div>
<div class="card p-4" style="max-width:700px">
    <form method="POST">
        <div class="mb-3"><label>Catégorie *</label>
            <select name="categorie_id" class="form-select" required>
                <option value="">— Choisir —</option>
                <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['nom']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label>Nom du plat *</label><input name="nom" class="form-control" required></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Prix (<?= CURRENCY ?>) *</label><input type="number" step="0.01" name="prix" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label>Temps préparation (min)</label><input type="number" name="temps_preparation" class="form-control" value="15"></div>
        </div>
        <div class="form-check mb-3"><input type="checkbox" name="disponible" class="form-check-input" checked><label class="form-check-label">Disponible</label></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
