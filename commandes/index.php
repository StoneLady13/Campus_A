<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur','caissier');

$u = user();
$filter = $_GET['filter'] ?? 'actives';
$where = match($filter) {
    'actives' => "WHERE c.statut IN ('en_attente','en_preparation','prete','servie')",
    'payees' => "WHERE c.statut='payee'",
    'jour' => "WHERE DATE(c.created_at)=CURDATE()",
    default => '',
};
$extra = $u['role']==='serveur' ? " AND c.serveur_id=" . (int)$u['id'] : "";
if ($extra) $where = $where ? "$where $extra" : "WHERE 1 $extra";

$commandes = $pdo->query("
    SELECT c.*, t.numero as table_num, u.nom as serveur_nom, u.prenom as serveur_prenom
    FROM commandes c
    LEFT JOIN tables_resto t ON c.table_id=t.id
    LEFT JOIN users u ON c.serveur_id=u.id
    $where
    ORDER BY c.created_at DESC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-receipt"></i> Commandes</h1>
    <?php if (has_role('serveur','manager')): ?>
        <a href="nouvelle.php" class="btn btn-primary"><i class="bi bi-plus"></i> Nouvelle commande</a>
    <?php endif; ?>
</div>

<div class="mb-3">
    <a href="?filter=actives" class="btn btn-sm <?= $filter==='actives'?'btn-primary':'btn-outline-primary' ?>">En cours</a>
    <a href="?filter=jour" class="btn btn-sm <?= $filter==='jour'?'btn-primary':'btn-outline-primary' ?>">Aujourd'hui</a>
    <a href="?filter=payees" class="btn btn-sm <?= $filter==='payees'?'btn-primary':'btn-outline-primary' ?>">Payées</a>
    <a href="?filter=tout" class="btn btn-sm <?= $filter==='tout'?'btn-primary':'btn-outline-primary' ?>">Toutes</a>
</div>

<div class="card p-3">
<?php if (!$commandes): ?>
    <p class="text-muted text-center py-4">Aucune commande.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>N°</th><th>Table</th><th>Serveur</th><th>Type</th><th>Total</th><th>Statut</th><th>Date</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($commandes as $c): ?>
            <tr>
                <td><strong><?= e($c['numero_commande']) ?></strong></td>
                <td><?= $c['table_num'] ? 'T'.$c['table_num'] : '-' ?></td>
                <td><?= e($c['serveur_prenom'].' '.$c['serveur_nom']) ?></td>
                <td><?= badge_statut($c['type']) ?></td>
                <td><strong><?= format_prix($c['total']) ?></strong></td>
                <td><?= badge_statut($c['statut']) ?></td>
                <td><small><?= format_date($c['created_at'],true) ?></small></td>
                <td><a href="view.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
