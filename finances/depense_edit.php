<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM depenses WHERE id=?");
$stmt->execute([$id]);
$d = $stmt->fetch();
if (!$d) { flash('error', 'Dépense introuvable.'); redirect('finances/depenses.php'); }

// Suppression
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM depenses WHERE id=?")->execute([$id]);
    flash('success', 'Dépense supprimée.');
    redirect('finances/depenses.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $categorie = $_POST['categorie'] ?? '';
    $libelle   = trim($_POST['libelle'] ?? '');
    $montant   = (float)str_replace(',', '.', $_POST['montant'] ?? '0');
    $date      = $_POST['date_depense'] ?? '';
    $mode      = $_POST['mode_paiement'] ?? 'virement';
    $ref       = trim($_POST['reference'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');

    $cats = ['salaires','loyer','charges','marketing','equipement','entretien','taxes','autres'];

    if (!$libelle || $montant <= 0 || !$date || !in_array($categorie, $cats, true)) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } else {
        $pdo->prepare("UPDATE depenses SET categorie=?, libelle=?, montant=?, date_depense=?, mode_paiement=?, reference=?, notes=? WHERE id=?")
            ->execute([$categorie, $libelle, $montant, $date, $mode, $ref, $notes, $id]);
        flash('success', 'Dépense modifiée.');
        redirect('finances/depenses.php');
    }
    $d = array_merge($d, $_POST);
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-pencil"></i> Modifier la dépense</h1>
    <a href="depenses.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>&nbsp; Retour</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Catégorie *</label>
                        <select name="categorie" class="form-select" required>
                            <?php foreach (['salaires'=>'Salaires','loyer'=>'Loyer','charges'=>'Charges','marketing'=>'Marketing','equipement'=>'Equipement','entretien'=>'Entretien','taxes'=>'Taxes','autres'=>'Autres'] as $k=>$v): ?>
                                <option value="<?= $k ?>" <?= $d['categorie']===$k?'selected':'' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3"><label>Date *</label><input type="date" name="date_depense" class="form-control" required value="<?= e($d['date_depense']) ?>"></div>
                </div>

                <div class="mb-3"><label>Libellé *</label><input type="text" name="libelle" class="form-control" required value="<?= e($d['libelle']) ?>"></div>

                <div class="row">
                    <div class="col-md-6 mb-3"><label>Montant (<?= CURRENCY ?>) *</label><input type="number" step="0.01" min="0" name="montant" class="form-control" required value="<?= e($d['montant']) ?>"></div>
                    <div class="col-md-6 mb-3"><label>Mode de paiement</label>
                        <select name="mode_paiement" class="form-select">
                            <?php foreach (['virement'=>'Virement','mobile_money'=>'Mobile Money','especes'=>'Espèces','prelevement'=>'Prélèvement','carte'=>'Carte bancaire','cheque'=>'Chèque'] as $k=>$v): ?>
                                <option value="<?= $k ?>" <?= $d['mode_paiement']===$k?'selected':'' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3"><label>Référence</label><input type="text" name="reference" class="form-control" value="<?= e($d['reference']) ?>"></div>
                <div class="mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="3"><?= e($d['notes']) ?></textarea></div>

                <button class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i>&nbsp; Enregistrer</button>
                <a href="depenses.php" class="btn btn-outline-secondary btn-lg">Annuler</a>
                <a href="?id=<?= $id ?>&delete=1" data-confirm="Supprimer définitivement cette dépense ?" class="btn btn-outline-secondary btn-lg float-end"><i class="bi bi-trash"></i>&nbsp; Supprimer</a>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
