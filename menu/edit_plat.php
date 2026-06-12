<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM plats WHERE id=?");
$stmt->execute([$id]);
$plat = $stmt->fetch();
if (!$plat) { flash('error','Plat introuvable'); redirect('menu/index.php'); }

$cats = $pdo->query("SELECT * FROM categories ORDER BY ordre")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['delete'])) {
        $pdo->prepare("DELETE FROM plats WHERE id=?")->execute([$id]);
        flash('success','Plat supprimé.');
        redirect('menu/index.php');
    }
    $pdo->prepare("UPDATE plats SET categorie_id=?, nom=?, description=?, prix=?, temps_preparation=?, disponible=? WHERE id=?")
        ->execute([
            $_POST['categorie_id'], $_POST['nom'], $_POST['description'],
            $_POST['prix'], $_POST['temps_preparation'], !empty($_POST['disponible'])?1:0, $id
        ]);
    flash('success','Plat mis à jour.');
    redirect('menu/index.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Modifier : <?= e($plat['nom']) ?></h1></div>
<div class="card p-4" style="max-width:700px">
    <form method="POST">
        <div class="mb-3"><label>Catégorie</label>
            <select name="categorie_id" class="form-select" required>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $plat['categorie_id']==$c['id']?'selected':'' ?>><?= e($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label>Nom</label><input name="nom" class="form-control" value="<?= e($plat['nom']) ?>" required></div>
        <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2"><?= e($plat['description']) ?></textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Prix</label><input type="number" step="0.01" name="prix" class="form-control" value="<?= e($plat['prix']) ?>" required></div>
            <div class="col-md-6 mb-3"><label>Temps préparation (min)</label><input type="number" name="temps_preparation" class="form-control" value="<?= e($plat['temps_preparation']) ?>"></div>
        </div>
        <div class="form-check mb-3"><input type="checkbox" name="disponible" class="form-check-input" <?= $plat['disponible']?'checked':'' ?>><label class="form-check-label">Disponible</label></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
        <button type="submit" name="delete" value="1" class="btn btn-outline-danger float-end" data-confirm="Supprimer ce plat ?">Supprimer</button>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
