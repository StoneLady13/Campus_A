<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','cuisine');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['delete'])) {
        $pdo->prepare("DELETE FROM ingredients WHERE id=?")->execute([(int)$_POST['delete']]);
        flash('success','Ingrédient supprimé.');
    } elseif (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE ingredients SET nom=?, unite=?, quantite_stock=?, seuil_alerte=?, prix_unitaire=?, fournisseur_id=? WHERE id=?")
            ->execute([$_POST['nom'], $_POST['unite'], $_POST['quantite_stock'], $_POST['seuil_alerte'], $_POST['prix_unitaire'], $_POST['fournisseur_id'] ?: null, $_POST['id']]);
        flash('success','Ingrédient mis à jour.');
    } else {
        $pdo->prepare("INSERT INTO ingredients (nom, unite, quantite_stock, seuil_alerte, prix_unitaire, fournisseur_id) VALUES (?,?,?,?,?,?)")
            ->execute([$_POST['nom'], $_POST['unite'], $_POST['quantite_stock'], $_POST['seuil_alerte'], $_POST['prix_unitaire'], $_POST['fournisseur_id'] ?: null]);
        flash('success','Ingrédient ajouté.');
    }
    redirect('stock/index.php');
}

$ingredients = $pdo->query("SELECT i.*, f.nom as fournisseur_nom FROM ingredients i LEFT JOIN fournisseurs f ON i.fournisseur_id=f.id ORDER BY i.nom")->fetchAll();
$fournisseurs = $pdo->query("SELECT * FROM fournisseurs WHERE actif=1 ORDER BY nom")->fetchAll();
$alertes = array_filter($ingredients, fn($i) => $i['quantite_stock'] <= $i['seuil_alerte']);

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-box-seam"></i> Stock</h1>
    <div>
        <a href="mouvements.php" class="btn btn-outline-primary"><i class="bi bi-arrow-left-right"></i> Mouvements</a>
        <?php if (has_role('manager')): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add"><i class="bi bi-plus"></i> Nouvel ingrédient</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($alertes): ?>
<div class="alert alert-warning">
    <h6><i class="bi bi-exclamation-triangle"></i> <?= count($alertes) ?> ingrédient(s) sous le seuil d'alerte</h6>
    <?php foreach ($alertes as $a): ?>
        <span class="badge bg-danger"><?= e($a['nom']) ?> : <?= $a['quantite_stock'] ?> <?= e($a['unite']) ?></span>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card p-3">
    <table class="table">
        <thead><tr><th>Ingrédient</th><th>Stock</th><th>Seuil</th><th>Prix unitaire</th><th>Fournisseur</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($ingredients as $i):
            $alerte = $i['quantite_stock'] <= $i['seuil_alerte'];
        ?>
            <tr class="<?= $alerte?'table-warning':'' ?>">
                <td><strong><?= e($i['nom']) ?></strong></td>
                <td><?= $i['quantite_stock'] ?> <?= e($i['unite']) ?></td>
                <td><?= $i['seuil_alerte'] ?> <?= e($i['unite']) ?></td>
                <td><?= format_prix($i['prix_unitaire']) ?></td>
                <td><?= e($i['fournisseur_nom']) ?: '-' ?></td>
                <td><?= $alerte?'<span class="badge bg-danger">À recommander</span>':'<span class="badge bg-success">OK</span>' ?></td>
                <td>
                    <?php if (has_role('manager','cuisine')): ?>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit-<?= $i['id'] ?>"><i class="bi bi-pencil"></i></button>
                    <?php endif; ?>
                    <?php if (has_role('manager')): ?>
                    <form method="POST" class="d-inline"><input type="hidden" name="delete" value="<?= $i['id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ?"><i class="bi bi-trash"></i></button></form>
                    <?php endif; ?>
                </td>
            </tr>
            <div class="modal fade" id="edit-<?= $i['id'] ?>">
                <div class="modal-dialog"><div class="modal-content"><form method="POST">
                    <div class="modal-header"><h5>Modifier : <?= e($i['nom']) ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $i['id'] ?>">
                        <div class="row">
                            <div class="col-8 mb-2"><label>Nom</label><input name="nom" class="form-control" value="<?= e($i['nom']) ?>" required></div>
                            <div class="col-4 mb-2"><label>Unité</label><input name="unite" class="form-control" value="<?= e($i['unite']) ?>"></div>
                            <div class="col-6 mb-2"><label>Quantité</label><input type="number" step="0.01" name="quantite_stock" class="form-control" value="<?= $i['quantite_stock'] ?>"></div>
                            <div class="col-6 mb-2"><label>Seuil alerte</label><input type="number" step="0.01" name="seuil_alerte" class="form-control" value="<?= $i['seuil_alerte'] ?>"></div>
                            <div class="col-6 mb-2"><label>Prix unitaire</label><input type="number" step="0.01" name="prix_unitaire" class="form-control" value="<?= $i['prix_unitaire'] ?>"></div>
                            <div class="col-6 mb-2"><label>Fournisseur</label>
                                <select name="fournisseur_id" class="form-select"><option value="">—</option>
                                <?php foreach ($fournisseurs as $f): ?><option value="<?= $f['id'] ?>" <?= $i['fournisseur_id']==$f['id']?'selected':'' ?>><?= e($f['nom']) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
                </form></div></div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="add">
    <div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header"><h5>Nouvel ingrédient</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row">
                <div class="col-8 mb-2"><label>Nom *</label><input name="nom" class="form-control" required></div>
                <div class="col-4 mb-2"><label>Unité</label><input name="unite" class="form-control" value="kg"></div>
                <div class="col-6 mb-2"><label>Quantité</label><input type="number" step="0.01" name="quantite_stock" class="form-control" value="0"></div>
                <div class="col-6 mb-2"><label>Seuil alerte</label><input type="number" step="0.01" name="seuil_alerte" class="form-control" value="5"></div>
                <div class="col-6 mb-2"><label>Prix unitaire</label><input type="number" step="0.01" name="prix_unitaire" class="form-control" value="0"></div>
                <div class="col-6 mb-2"><label>Fournisseur</label>
                    <select name="fournisseur_id" class="form-select"><option value="">—</option>
                    <?php foreach ($fournisseurs as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['nom']) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Ajouter</button></div>
    </form></div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
