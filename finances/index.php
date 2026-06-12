<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

// Mois affiche (par defaut : mois en cours)
$mois = $_GET['mois'] ?? date('Y-m');
$debut = new DateTime($mois . '-01');
$fin   = (clone $debut)->modify('last day of this month');
$debutStr = $debut->format('Y-m-d');
$finStr   = $fin->format('Y-m-d');

// --- KPI du mois selectionne ---
$ca = $pdo->prepare("SELECT COALESCE(SUM(montant_total),0) AS total, COUNT(*) AS nb FROM factures WHERE DATE(created_at) BETWEEN ? AND ?");
$ca->execute([$debutStr, $finStr]);
$caMois = $ca->fetch();

$dep = $pdo->prepare("SELECT COALESCE(SUM(montant),0) AS total FROM depenses WHERE date_depense BETWEEN ? AND ?");
$dep->execute([$debutStr, $finStr]);
$depMois = (float)$dep->fetch()['total'];

$caTotal = (float)$caMois['total'];
$marge   = $caTotal - $depMois;
$tauxMarge = $caTotal > 0 ? ($marge / $caTotal) * 100 : 0;

// Ticket moyen
$tm = $caMois['nb'] > 0 ? $caTotal / $caMois['nb'] : 0;

// --- Repartition des depenses par categorie ---
$stmt = $pdo->prepare("SELECT categorie, SUM(montant) AS total FROM depenses WHERE date_depense BETWEEN ? AND ? GROUP BY categorie ORDER BY total DESC");
$stmt->execute([$debutStr, $finStr]);
$repartition = $stmt->fetchAll();

// --- CA des 12 derniers mois ---
$ca12 = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS mois,
           COALESCE(SUM(montant_total),0) AS ca
    FROM factures
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY mois
")->fetchAll();

$dep12 = $pdo->query("
    SELECT DATE_FORMAT(date_depense, '%Y-%m') AS mois,
           COALESCE(SUM(montant),0) AS dep
    FROM depenses
    WHERE date_depense >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY DATE_FORMAT(date_depense, '%Y-%m')
    ORDER BY mois
")->fetchAll();

// Fusionner CA + Depenses sur 12 mois
$serie = [];
for ($i = 11; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("-$i month"));
    $serie[$m] = ['ca' => 0, 'dep' => 0];
}
foreach ($ca12 as $r)  { if (isset($serie[$r['mois']])) $serie[$r['mois']]['ca']  = (float)$r['ca']; }
foreach ($dep12 as $r) { if (isset($serie[$r['mois']])) $serie[$r['mois']]['dep'] = (float)$r['dep']; }

// Modes de paiement (sur le mois)
$pay = $pdo->prepare("
    SELECT pa.mode, COUNT(*) AS nb, COALESCE(SUM(pa.montant),0) AS total
    FROM paiements pa
    JOIN factures f ON f.id = pa.facture_id
    WHERE DATE(f.created_at) BETWEEN ? AND ?
    GROUP BY pa.mode ORDER BY total DESC
");
$pay->execute([$debutStr, $finStr]);
$modes = $pay->fetchAll();

// Couleurs par categorie
$couleurs = [
    'salaires'   => '#8b4513',
    'loyer'      => '#c9a961',
    'charges'    => '#5a9367',
    'marketing'  => '#d97757',
    'equipement' => '#6b5b95',
    'entretien'  => '#4a90a4',
    'taxes'      => '#b35454',
    'autres'     => '#8e8e8e',
];

function categorie_label_fin($c) {
    return ['salaires'=>'Salaires','loyer'=>'Loyer','charges'=>'Charges','marketing'=>'Marketing','equipement'=>'Equipement','entretien'=>'Entretien','taxes'=>'Taxes','autres'=>'Autres'][$c] ?? $c;
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-graph-up-arrow"></i> Tableau financier</h1>
    <div class="d-flex align-items-center gap-2">
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="text-muted small mb-0">Mois :</label>
            <input type="month" name="mois" value="<?= e($mois) ?>" class="form-control form-control-sm" onchange="this.form.submit()">
        </form>
        <a href="depenses.php" class="btn btn-outline-primary"><i class="bi bi-receipt"></i>&nbsp; Dépenses</a>
        <a href="depense_new.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i>&nbsp; Nouvelle dépense</a>
    </div>
</div>

<!-- KPI -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color:#5a9367">
            <div class="stat-value text-success"><?= format_prix($caTotal) ?></div>
            <div class="stat-label">Chiffre d'affaires (<?= $caMois['nb'] ?> factures)</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color:#b35454">
            <div class="stat-value text-danger"><?= format_prix($depMois) ?></div>
            <div class="stat-label">Dépenses du mois</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color:#8b4513">
            <div class="stat-value" style="color:<?= $marge >= 0 ? 'var(--brick)' : '#b35454' ?>"><?= format_prix($marge) ?></div>
            <div class="stat-label">Marge nette (<?= number_format($tauxMarge, 1, ',', ' ') ?>%)</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color:#c9a961">
            <div class="stat-value text-warning"><?= format_prix($tm) ?></div>
            <div class="stat-label">Ticket moyen</div>
        </div>
    </div>
</div>

<!-- Graphique CA vs Depenses (12 mois) -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card p-4">
            <h5>CA vs Dépenses — 12 derniers mois</h5>
            <canvas id="chart-evolution" height="80"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <!-- Repartition des depenses -->
    <div class="col-md-7 mb-3">
        <div class="card p-4">
            <h5>Répartition des dépenses (<?= e(strftime_fr($debut)) ?> <?= e($debut->format('Y')) ?>)</h5>
            <?php if (!$repartition): ?>
                <p class="text-muted mt-3">Aucune dépense ce mois.</p>
            <?php else: ?>
                <?php $maxR = max(array_column($repartition,'total')) ?: 1; ?>
                <?php foreach ($repartition as $r): $col = $couleurs[$r['categorie']] ?? '#8e8e8e'; ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span><strong><?= categorie_label_fin($r['categorie']) ?></strong></span>
                            <span class="text-muted"><?= format_prix($r['total']) ?> · <?= number_format(($r['total']/$depMois)*100, 1, ',', ' ') ?>%</span>
                        </div>
                        <div class="progress mt-1" style="height:10px">
                            <div class="progress-bar" style="width:<?= ($r['total']/$maxR)*100 ?>%; background:<?= $col ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modes de paiement -->
    <div class="col-md-5 mb-3">
        <div class="card p-4">
            <h5>Modes de paiement</h5>
            <?php if (!$modes): ?>
                <p class="text-muted mt-3">Pas encore d'encaissements ce mois.</p>
            <?php else: ?>
                <?php $totalPay = array_sum(array_column($modes,'total')) ?: 1; ?>
                <table class="table mb-0">
                    <thead><tr><th>Mode</th><th class="text-end">Nb</th><th class="text-end">Total</th><th class="text-end">%</th></tr></thead>
                    <tbody>
                    <?php foreach ($modes as $m): ?>
                        <tr>
                            <td><?= badge_statut($m['mode']) ?></td>
                            <td class="text-end"><?= $m['nb'] ?></td>
                            <td class="text-end"><strong><?= format_prix($m['total']) ?></strong></td>
                            <td class="text-end text-muted"><?= number_format(($m['total']/$totalPay)*100, 1, ',', ' ') ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= json_encode(array_map(fn($m)=>date('M Y', strtotime($m.'-01')), array_keys($serie))) ?>;
const caData = <?= json_encode(array_map(fn($v)=>$v['ca'], array_values($serie))) ?>;
const depData = <?= json_encode(array_map(fn($v)=>$v['dep'], array_values($serie))) ?>;

new Chart(document.getElementById('chart-evolution'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'CA (<?= CURRENCY ?>)',       data: caData,  backgroundColor: 'rgba(90,147,103,0.75)', borderColor: '#5a9367', borderWidth: 1 },
            { label: 'Dépenses (<?= CURRENCY ?>)', data: depData, backgroundColor: 'rgba(179,84,84,0.75)',  borderColor: '#b35454', borderWidth: 1 },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => v.toLocaleString('fr-FR') + ' <?= CURRENCY ?>' } } }
    }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
