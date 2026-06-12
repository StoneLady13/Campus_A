<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager', 'serveur');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tables_resto WHERE id=?");
$stmt->execute([$id]);
$table = $stmt->fetch();
if (!$table) { flash('error','Table introuvable'); redirect('tables/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete']) && has_role('manager')) {
        $pdo->prepare("DELETE FROM tables_resto WHERE id=?")->execute([$id]);
        flash('success', 'Table supprimée.');
        redirect('tables/index.php');
    }
    if (has_role('manager')) {
        $pdo->prepare("UPDATE tables_resto SET numero=?, capacite=?, emplacement=?, statut=? WHERE id=?")
            ->execute([$_POST['numero'], $_POST['capacite'], $_POST['emplacement'], $_POST['statut'], $id]);
    } else {
        $pdo->prepare("UPDATE tables_resto SET statut=? WHERE id=?")->execute([$_POST['statut'], $id]);
    }
    flash('success', 'Table mise à jour.');
    redirect('tables/index.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Table T<?= $table['numero'] ?></h1></div>
<div class="card p-4" style="max-width:600px">
    <form method="POST">
        <?php if (has_role('manager')): ?>
            <div class="mb-3"><label>Numéro</label><input type="number" name="numero" class="form-control" value="<?= e($table['numero']) ?>" required></div>
            <div class="mb-3"><label>Capacité</label><input type="number" name="capacite" class="form-control" value="<?= e($table['capacite']) ?>" required></div>
            <div class="mb-3"><label>Emplacement</label><input type="text" name="emplacement" class="form-control" value="<?= e($table['emplacement']) ?>"></div>
        <?php endif; ?>
        <div class="mb-3"><label>Statut</label>
            <select name="statut" class="form-select">
                <?php foreach (['libre','occupee','reservee','hors_service'] as $s): ?>
                    <option value="<?= $s ?>" <?= $table['statut']===$s?'selected':'' ?>><?= str_replace('_',' ',$s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
        <?php if (has_role('manager')): ?>
            <button type="submit" name="delete" value="1" class="btn btn-outline-danger float-end" data-confirm="Supprimer cette table ?">Supprimer</button>
        <?php endif; ?>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
