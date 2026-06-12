<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['delete'])) {
        $pdo->prepare("UPDATE fournisseurs SET actif=0 WHERE id=?")->execute([(int)$_POST['delete']]);
        flash('success','Fournisseur désactivé.');
    } elseif (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE fournisseurs SET nom=?, contact=?, telephone=?, email=?, adresse=?, actif=? WHERE id=?")
            ->execute([$_POST['nom'], $_POST['contact'], $_POST['telephone'], $_POST['email'], $_POST['adresse'], !empty($_POST['actif'])?1:0, $_POST['id']]);
    } else {
        $pdo->prepare("INSERT INTO fournisseurs (nom, contact, telephone, email, adresse) VALUES (?,?,?,?,?)")
            ->execute([$_POST['nom'], $_POST['contact'], $_POST['telephone'], $_POST['email'], $_POST['adresse']]);
        flash('success','Fournisseur ajouté.');
    }
    redirect('fournisseurs/index.php');
}

$fournisseurs = $pdo->query("SELECT * FROM fournisseurs ORDER BY nom")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-truck"></i> Fournisseurs</h1>
    <div>
        <a href="commandes.php" class="btn btn-outline-primary"><i class="bi bi-receipt"></i> Commandes fournisseurs</a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add"><i class="bi bi-plus"></i> Nouveau</button>
    </div>
</div>

<div class="row">
<?php foreach ($fournisseurs as $f): ?>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <h5><?= e($f['nom']) ?></h5>
                <?= $f['actif']?'<span class="badge bg-success">Actif</span>':'<span class="badge bg-secondary">Inactif</span>' ?>
            </div>
            <p class="text-muted small mb-2"><?= e($f['contact']) ?></p>
            <p class="mb-1"><i class="bi bi-telephone"></i> <?= e($f['telephone']) ?></p>
            <p class="mb-1"><i class="bi bi-envelope"></i> <?= e($f['email']) ?></p>
            <p class="small text-muted"><?= e($f['adresse']) ?></p>
            <div class="mt-auto">
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit-<?= $f['id'] ?>"><i class="bi bi-pencil"></i> Modifier</button>
                <form method="POST" class="d-inline"><input type="hidden" name="delete" value="<?= $f['id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Désactiver ?"><i class="bi bi-trash"></i></button></form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="edit-<?= $f['id'] ?>">
        <div class="modal-dialog"><div class="modal-content"><form method="POST">
            <div class="modal-header"><h5>Modifier</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $f['id'] ?>">
                <div class="mb-2"><label>Nom</label><input name="nom" class="form-control" value="<?= e($f['nom']) ?>" required></div>
                <div class="mb-2"><label>Contact</label><input name="contact" class="form-control" value="<?= e($f['contact']) ?>"></div>
                <div class="row">
                    <div class="col-6 mb-2"><label>Téléphone</label><input name="telephone" class="form-control" value="<?= e($f['telephone']) ?>"></div>
                    <div class="col-6 mb-2"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($f['email']) ?>"></div>
                </div>
                <div class="mb-2"><label>Adresse</label><textarea name="adresse" class="form-control" rows="2"><?= e($f['adresse']) ?></textarea></div>
                <div class="form-check"><input type="checkbox" name="actif" class="form-check-input" <?= $f['actif']?'checked':'' ?>><label class="form-check-label">Actif</label></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
        </form></div></div>
    </div>
<?php endforeach; ?>
</div>

<div class="modal fade" id="add">
    <div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header"><h5>Nouveau fournisseur</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label>Nom *</label><input name="nom" class="form-control" required></div>
            <div class="mb-2"><label>Contact</label><input name="contact" class="form-control"></div>
            <div class="row">
                <div class="col-6 mb-2"><label>Téléphone</label><input name="telephone" class="form-control"></div>
                <div class="col-6 mb-2"><label>Email</label><input type="email" name="email" class="form-control"></div>
            </div>
            <div class="mb-2"><label>Adresse</label><textarea name="adresse" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Ajouter</button></div>
    </form></div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
