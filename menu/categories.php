<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['delete'])) {
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_POST['delete']]);
        flash('success','Catégorie supprimée.');
    } elseif (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE categories SET nom=?, description=?, ordre=?, actif=? WHERE id=?")
            ->execute([$_POST['nom'], $_POST['description'], $_POST['ordre'], !empty($_POST['actif'])?1:0, $_POST['id']]);
        flash('success','Catégorie mise à jour.');
    } else {
        $pdo->prepare("INSERT INTO categories (nom, description, ordre, actif) VALUES (?,?,?,1)")
            ->execute([$_POST['nom'], $_POST['description'], $_POST['ordre']]);
        flash('success','Catégorie ajoutée.');
    }
    redirect('menu/categories.php');
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY ordre")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-tags"></i> Catégories</h1></div>

<div class="row">
    <div class="col-md-5">
        <div class="card p-4">
            <h5>Ajouter une catégorie</h5>
            <form method="POST">
                <div class="mb-3"><label>Nom *</label><input name="nom" class="form-control" required></div>
                <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="mb-3"><label>Ordre</label><input type="number" name="ordre" class="form-control" value="0"></div>
                <button class="btn btn-primary">Ajouter</button>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-3">
            <table class="table">
                <thead><tr><th>Ordre</th><th>Nom</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($cats as $c): ?>
                    <tr>
                        <td><?= $c['ordre'] ?></td>
                        <td><?= e($c['nom']) ?><br><small class="text-muted"><?= e($c['description']) ?></small></td>
                        <td><?= $c['actif']?'<span class="badge bg-success">Actif</span>':'<span class="badge bg-secondary">Inactif</span>' ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit-<?= $c['id'] ?>"><i class="bi bi-pencil"></i></button>
                            <form method="POST" class="d-inline"><input type="hidden" name="delete" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ?"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    <div class="modal fade" id="edit-<?= $c['id'] ?>">
                        <div class="modal-dialog"><div class="modal-content"><form method="POST">
                            <div class="modal-header"><h5>Modifier</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <div class="mb-3"><label>Nom</label><input name="nom" class="form-control" value="<?= e($c['nom']) ?>" required></div>
                                <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?= e($c['description']) ?></textarea></div>
                                <div class="mb-3"><label>Ordre</label><input type="number" name="ordre" class="form-control" value="<?= $c['ordre'] ?>"></div>
                                <div class="form-check"><input type="checkbox" name="actif" class="form-check-input" <?= $c['actif']?'checked':'' ?>><label class="form-check-label">Actif</label></div>
                            </div>
                            <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
                        </form></div></div>
                    </div>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
