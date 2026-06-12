<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('caissier','manager');

$aFacturer = $pdo->query("
    SELECT c.*, t.numero as table_num
    FROM commandes c
    LEFT JOIN tables_resto t ON c.table_id=t.id
    WHERE c.statut IN ('servie','prete')
    ORDER BY c.created_at ASC
")->fetchAll();

$jour = $pdo->query("SELECT COUNT(*) as nb, COALESCE(SUM(montant_total),0) as ca FROM factures WHERE DATE(created_at)=CURDATE()")->fetch();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-cash-stack"></i> Caisse</h1></div>

<div class="row mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-value text-primary"><?= count($aFacturer) ?></div><div class="stat-label">À encaisser</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-value text-success"><?= $jour['nb'] ?></div><div class="stat-label">Factures du jour</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-value"><?= format_prix($jour['ca']) ?></div><div class="stat-label">CA du jour</div></div></div>
</div>

<div class="card p-3">
    <h5>Commandes à encaisser</h5>
    <?php if (!$aFacturer): ?>
        <p class="text-muted text-center py-4">Aucune commande à encaisser.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>N°</th><th>Table</th><th>Heure</th><th>Statut</th><th>Montant</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($aFacturer as $c): ?>
                <tr>
                    <td><strong><?= e($c['numero_commande']) ?></strong></td>
                    <td><?= $c['table_num']?'T'.$c['table_num']:'-' ?></td>
                    <td><?= date('H:i', strtotime($c['created_at'])) ?></td>
                    <td><?= badge_statut($c['statut']) ?></td>
                    <td><strong><?= format_prix($c['total']) ?></strong></td>
                    <td><a href="facturer.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm"><i class="bi bi-cash"></i> Encaisser</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
