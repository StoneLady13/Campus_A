<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('cuisine','manager');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $itemId = (int)$_POST['item_id'];
    $statut = $_POST['statut'];
    $pdo->prepare("UPDATE commande_items SET statut=? WHERE id=?")->execute([$statut, $itemId]);

    // Si toutes les lignes sont pretes/servies, mettre la commande a "prete"
    $cmdId = (int)$_POST['commande_id'];
    $countPending = $pdo->prepare("SELECT COUNT(*) FROM commande_items WHERE commande_id=? AND statut IN ('en_attente','en_preparation')");
    $countPending->execute([$cmdId]);
    if ($countPending->fetchColumn() == 0) {
        $pdo->prepare("UPDATE commandes SET statut='prete' WHERE id=? AND statut!='payee'")->execute([$cmdId]);
    } else {
        $pdo->prepare("UPDATE commandes SET statut='en_preparation' WHERE id=? AND statut='en_attente'")->execute([$cmdId]);
    }
    redirect('commandes/cuisine.php');
}

$cmds = $pdo->query("
    SELECT c.*, t.numero as table_num
    FROM commandes c
    LEFT JOIN tables_resto t ON c.table_id=t.id
    WHERE c.statut IN ('en_attente','en_preparation')
    ORDER BY c.created_at ASC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-fire"></i> Écran Cuisine</h1>
    <small class="text-muted">Auto-refresh toutes les 30s</small>
</div>

<?php if (!$cmds): ?>
    <div class="card p-5 text-center">
        <h3 class="text-muted"><i class="bi bi-check-circle"></i> Aucune commande en attente</h3>
    </div>
<?php endif; ?>

<div class="row">
<?php foreach ($cmds as $c):
    $items = $pdo->prepare("SELECT ci.*, p.nom as plat_nom, p.temps_preparation FROM commande_items ci JOIN plats p ON ci.plat_id=p.id WHERE commande_id=? AND ci.statut!='servi'");
    $items->execute([$c['id']]);
    $items = $items->fetchAll();
    if (!$items) continue;
    $elapsed = round((time() - strtotime($c['created_at']))/60);
?>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between bg-<?= $elapsed>20?'danger':($elapsed>10?'warning':'primary') ?> text-white">
                <div>
                    <strong><?= e($c['numero_commande']) ?></strong><br>
                    <small>Table <?= $c['table_num'] ?? '-' ?></small>
                </div>
                <div class="text-end">
                    <strong><?= $elapsed ?>'</strong><br>
                    <small><?= date('H:i', strtotime($c['created_at'])) ?></small>
                </div>
            </div>
            <div class="card-body">
                <?php foreach ($items as $it): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <div>
                            <strong><?= $it['quantite'] ?>x <?= e($it['plat_nom']) ?></strong>
                            <?php if ($it['notes']): ?><br><small class="text-warning">⚠️ <?= e($it['notes']) ?></small><?php endif; ?>
                            <br><span class="badge bg-<?= $it['statut']==='en_attente'?'warning':($it['statut']==='en_preparation'?'info':'success') ?>"><?= str_replace('_',' ',$it['statut']) ?></span>
                        </div>
                        <div>
                            <?php if ($it['statut']==='en_attente'): ?>
                                <form method="POST"><input type="hidden" name="item_id" value="<?= $it['id'] ?>"><input type="hidden" name="commande_id" value="<?= $c['id'] ?>"><input type="hidden" name="statut" value="en_preparation"><button class="btn btn-sm btn-info">Démarrer</button></form>
                            <?php elseif ($it['statut']==='en_preparation'): ?>
                                <form method="POST"><input type="hidden" name="item_id" value="<?= $it['id'] ?>"><input type="hidden" name="commande_id" value="<?= $c['id'] ?>"><input type="hidden" name="statut" value="pret"><button class="btn btn-sm btn-success">Prêt</button></form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<script>setTimeout(() => location.reload(), 30000);</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
