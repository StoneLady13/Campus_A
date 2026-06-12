<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('caissier','manager');

$periode = $_GET['periode'] ?? 'jour';
$where = match($periode) {
    'jour' => "WHERE DATE(f.created_at)=CURDATE()",
    'semaine' => "WHERE f.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)",
    'mois' => "WHERE MONTH(f.created_at)=MONTH(CURDATE()) AND YEAR(f.created_at)=YEAR(CURDATE())",
    default => '',
};
$factures = $pdo->query("
    SELECT f.*, c.numero_commande, t.numero as table_num, p.mode as paiement_mode
    FROM factures f
    JOIN commandes c ON f.commande_id=c.id
    LEFT JOIN tables_resto t ON c.table_id=t.id
    LEFT JOIN paiements p ON p.facture_id=f.id
    $where
    ORDER BY f.created_at DESC
")->fetchAll();
$total = array_sum(array_column($factures, 'montant_total'));

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-receipt-cutoff"></i> Factures</h1></div>

<div class="mb-3">
    <a href="?periode=jour" class="btn btn-sm <?= $periode==='jour'?'btn-primary':'btn-outline-primary' ?>">Aujourd'hui</a>
    <a href="?periode=semaine" class="btn btn-sm <?= $periode==='semaine'?'btn-primary':'btn-outline-primary' ?>">7 derniers jours</a>
    <a href="?periode=mois" class="btn btn-sm <?= $periode==='mois'?'btn-primary':'btn-outline-primary' ?>">Ce mois</a>
    <a href="?periode=tout" class="btn btn-sm <?= $periode==='tout'?'btn-primary':'btn-outline-primary' ?>">Toutes</a>
</div>

<div class="row mb-3">
    <div class="col-md-6"><div class="stat-card"><div class="stat-value"><?= count($factures) ?></div><div class="stat-label">Nombre de factures</div></div></div>
    <div class="col-md-6"><div class="stat-card"><div class="stat-value text-success"><?= format_prix($total) ?></div><div class="stat-label">Chiffre d'affaires</div></div></div>
</div>

<div class="card p-3">
    <?php if (!$factures): ?>
        <p class="text-muted text-center py-4">Aucune facture.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>N°</th><th>Commande</th><th>Table</th><th>Date</th><th>Mode</th><th>Total</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($factures as $f): ?>
                <tr>
                    <td><?= e($f['numero_facture']) ?></td>
                    <td><?= e($f['numero_commande']) ?></td>
                    <td><?= $f['table_num']?'T'.$f['table_num']:'-' ?></td>
                    <td><?= format_date($f['created_at'], true) ?></td>
                    <td><?= badge_statut($f['paiement_mode']) ?></td>
                    <td><strong><?= format_prix($f['montant_total']) ?></strong></td>
                    <td><a href="facture.php?id=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
