<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$jour = $pdo->query("SELECT COUNT(*) as nb, COALESCE(SUM(montant_total),0) as ca FROM factures WHERE DATE(created_at)=CURDATE()")->fetch();
$mois = $pdo->query("SELECT COUNT(*) as nb, COALESCE(SUM(montant_total),0) as ca FROM factures WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetch();
$cmdEnCours = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut IN ('en_attente','en_preparation','prete','servie')")->fetchColumn();
$resaJour = $pdo->query("SELECT COUNT(*) FROM reservations WHERE date_reservation=CURDATE() AND statut IN ('en_attente','confirmee')")->fetchColumn();
$alertesStock = $pdo->query("SELECT COUNT(*) FROM ingredients WHERE quantite_stock <= seuil_alerte")->fetchColumn();
$nbClients = $pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();

$topPlats = $pdo->query("
    SELECT p.nom, SUM(ci.quantite) as total
    FROM commande_items ci
    JOIN plats p ON ci.plat_id=p.id
    JOIN commandes c ON ci.commande_id=c.id
    WHERE c.statut='payee' AND MONTH(c.created_at)=MONTH(CURDATE())
    GROUP BY p.id, p.nom ORDER BY total DESC LIMIT 5
")->fetchAll();

$ca7j = $pdo->query("
    SELECT DATE(created_at) as jour, COALESCE(SUM(montant_total),0) as total
    FROM factures
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at) ORDER BY jour
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-speedometer2"></i> Dashboard</h1><small class="text-muted"><?= format_date(date('Y-m-d')) ?></small></div>

<div class="row mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success"><?= format_prix($jour['ca']) ?></div><div class="stat-label">CA du jour (<?= $jour['nb'] ?> factures)</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-primary"><?= format_prix($mois['ca']) ?></div><div class="stat-label">CA du mois (<?= $mois['nb'] ?> factures)</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning"><?= $cmdEnCours ?></div><div class="stat-label">Commandes en cours</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-info"><?= $resaJour ?></div><div class="stat-label">Réservations du jour</div></div></div>
</div>

<div class="row mb-4">
    <div class="col-md-3"><div class="stat-card" style="border-left-color:#dc3545"><div class="stat-value text-danger"><?= $alertesStock ?></div><div class="stat-label">Alertes stock</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $nbClients ?></div><div class="stat-label">Clients inscrits</div></div></div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card p-4">
            <h5>CA des 7 derniers jours</h5>
            <canvas id="chart-ca" height="120"></canvas>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card p-4">
            <h5>Top 5 plats du mois</h5>
            <?php if (!$topPlats): ?>
                <p class="text-muted">Pas encore de données.</p>
            <?php else: ?>
                <?php $max = max(array_column($topPlats,'total')) ?: 1; ?>
                <?php foreach ($topPlats as $p): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between"><span><?= e($p['nom']) ?></span><strong><?= $p['total'] ?></strong></div>
                        <div class="progress" style="height:6px"><div class="progress-bar bg-primary" style="width:<?= ($p['total']/$max)*100 ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card p-4">
            <h5>Raccourcis</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= APP_URL ?>/tables/index.php" class="btn btn-outline-primary"><i class="bi bi-grid-3x3-gap"></i> Plan de salle</a>
                <a href="<?= APP_URL ?>/commandes/cuisine.php" class="btn btn-outline-primary"><i class="bi bi-fire"></i> Écran cuisine</a>
                <a href="<?= APP_URL ?>/caisse/index.php" class="btn btn-outline-primary"><i class="bi bi-cash-stack"></i> Caisse</a>
                <a href="<?= APP_URL ?>/stock/index.php" class="btn btn-outline-primary"><i class="bi bi-box-seam"></i> Stock</a>
                <a href="<?= APP_URL ?>/fournisseurs/commande_new.php" class="btn btn-outline-primary"><i class="bi bi-truck"></i> Cmd fournisseur</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chart-ca');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_map(fn($x)=>date('d/m', strtotime($x['jour'])), $ca7j)) ?>,
        datasets: [{
            label: 'CA (<?= CURRENCY ?>)',
            data: <?= json_encode(array_map(fn($x)=>(float)$x['total'], $ca7j)) ?>,
            borderColor: '#8b4513', backgroundColor: 'rgba(201,169,97,0.15)', fill: true, tension: 0.35, borderWidth: 2, pointBackgroundColor: '#c9a961', pointBorderColor: '#8b4513', pointRadius: 4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
