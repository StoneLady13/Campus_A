<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur','cuisine','caissier');

$id = (int)($_GET['id'] ?? 0);
$cmd = $pdo->prepare("SELECT c.*, t.numero as table_num, u.nom as serveur_nom, u.prenom as serveur_prenom FROM commandes c LEFT JOIN tables_resto t ON c.table_id=t.id LEFT JOIN users u ON c.serveur_id=u.id WHERE c.id=?");
$cmd->execute([$id]);
$c = $cmd->fetch();
if (!$c) { flash('error','Commande introuvable'); redirect('commandes/index.php'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['action'])) {
    if ($_POST['action']==='changer_statut') {
        $pdo->prepare("UPDATE commandes SET statut=? WHERE id=?")->execute([$_POST['statut'], $id]);
        if ($_POST['statut']==='servie' && $c['table_id']) {
            // pas de changement de table
        }
        flash('success','Statut mis à jour.');
    } elseif ($_POST['action']==='annuler') {
        $pdo->prepare("UPDATE commandes SET statut='annulee' WHERE id=?")->execute([$id]);
        if ($c['table_id']) $pdo->prepare("UPDATE tables_resto SET statut='libre' WHERE id=?")->execute([$c['table_id']]);
        flash('success','Commande annulée.');
    }
    redirect('commandes/view.php?id='.$id);
}

$items = $pdo->prepare("SELECT ci.*, p.nom as plat_nom FROM commande_items ci JOIN plats p ON ci.plat_id=p.id WHERE commande_id=?");
$items->execute([$id]);
$items = $items->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-receipt"></i> <?= e($c['numero_commande']) ?></h1>
    <div>
        <a href="index.php" class="btn btn-outline-secondary">Retour</a>
        <?php if (has_role('caissier','manager') && in_array($c['statut'],['servie','prete'])): ?>
            <a href="../caisse/facturer.php?id=<?= $id ?>" class="btn btn-primary"><i class="bi bi-cash"></i> Encaisser</a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <h5>Détails</h5>
            <div class="row mb-3">
                <div class="col-6"><small class="text-muted">Table</small><div><?= $c['table_num']?'T'.$c['table_num']:'-' ?></div></div>
                <div class="col-6"><small class="text-muted">Serveur</small><div><?= e($c['serveur_prenom'].' '.$c['serveur_nom']) ?></div></div>
                <div class="col-6 mt-2"><small class="text-muted">Type</small><div><?= badge_statut($c['type']) ?></div></div>
                <div class="col-6 mt-2"><small class="text-muted">Statut</small><div><?= badge_statut($c['statut']) ?></div></div>
            </div>
            <?php if ($c['notes']): ?><div class="alert alert-info"><strong>Notes :</strong> <?= e($c['notes']) ?></div><?php endif; ?>

            <h6>Articles</h6>
            <table class="table">
                <thead><tr><th>Plat</th><th>Qté</th><th>P.U.</th><th>Total</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= e($it['plat_nom']) ?><?php if ($it['notes']): ?><br><small class="text-muted"><?= e($it['notes']) ?></small><?php endif; ?></td>
                        <td><?= $it['quantite'] ?></td>
                        <td><?= format_prix($it['prix_unitaire']) ?></td>
                        <td><strong><?= format_prix($it['sous_total']) ?></strong></td>
                        <td><?= badge_statut($it['statut']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h6>Récapitulatif</h6>
            <div class="d-flex justify-content-between"><span>Sous-total HT</span><strong><?= format_prix($c['sous_total']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>TVA</span><strong><?= format_prix($c['tva']) ?></strong></div>
            <hr>
            <div class="d-flex justify-content-between fs-5"><strong>TOTAL</strong><strong class="text-primary"><?= format_prix($c['total']) ?></strong></div>
        </div>

        <?php if ($c['statut']!=='payee' && $c['statut']!=='annulee'): ?>
        <div class="card p-3">
            <h6>Changer le statut</h6>
            <?php $next = ['en_attente'=>['en_preparation'=>'Mettre en préparation'],'en_preparation'=>['prete'=>'Marquer prête'],'prete'=>['servie'=>'Marquer servie']]; ?>
            <?php foreach ($next[$c['statut']] ?? [] as $s=>$lbl): ?>
                <form method="POST" class="mb-2"><input type="hidden" name="action" value="changer_statut"><input type="hidden" name="statut" value="<?= $s ?>"><button class="btn btn-primary w-100"><?= e($lbl) ?></button></form>
            <?php endforeach; ?>
            <?php if (has_role('manager','serveur')): ?>
            <form method="POST"><input type="hidden" name="action" value="annuler"><button class="btn btn-outline-danger w-100" data-confirm="Annuler la commande ?">Annuler la commande</button></form>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
