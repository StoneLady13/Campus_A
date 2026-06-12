<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager', 'serveur');

$tables = $pdo->query("SELECT * FROM tables_resto ORDER BY numero")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-grid-3x3-gap"></i> Plan de salle</h1>
    <?php if (has_role('manager')): ?>
        <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Nouvelle table</a>
    <?php endif; ?>
</div>

<div class="row mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success"><?= count(array_filter($tables, fn($t)=>$t['statut']==='libre')) ?></div><div class="stat-label">Tables libres</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-danger"><?= count(array_filter($tables, fn($t)=>$t['statut']==='occupee')) ?></div><div class="stat-label">Occupées</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning"><?= count(array_filter($tables, fn($t)=>$t['statut']==='reservee')) ?></div><div class="stat-label">Réservées</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= count($tables) ?></div><div class="stat-label">Total</div></div></div>
</div>

<div class="card p-4">
    <h5 class="mb-3">Vue d'ensemble</h5>
    <div class="d-flex flex-wrap">
        <?php foreach ($tables as $t): ?>
            <a href="edit.php?id=<?= $t['id'] ?>" class="table-resto <?= e($t['statut']) ?>" title="<?= e($t['emplacement']) ?>">
                <div class="num">T<?= $t['numero'] ?></div>
                <div class="cap"><i class="bi bi-people"></i> <?= $t['capacite'] ?></div>
                <small><?= str_replace('_',' ',e($t['statut'])) ?></small>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="mt-3 small text-muted">
        <span class="badge bg-success">Libre</span>
        <span class="badge bg-danger">Occupée</span>
        <span class="badge bg-warning text-dark">Réservée</span>
        <span class="badge bg-secondary">Hors service</span>
    </div>
</div>

<div class="card p-4 mt-4">
    <h5>Liste détaillée</h5>
    <table class="table">
        <thead><tr><th>N°</th><th>Capacité</th><th>Emplacement</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($tables as $t): ?>
            <tr>
                <td><strong>T<?= $t['numero'] ?></strong></td>
                <td><i class="bi bi-people"></i> <?= $t['capacite'] ?></td>
                <td><?= e($t['emplacement']) ?></td>
                <td><?= badge_statut($t['statut']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <?php if (has_role('serveur')): ?>
                        <a href="../commandes/nouvelle.php?table_id=<?= $t['id'] ?>" class="btn btn-sm btn-accent">Commander</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
