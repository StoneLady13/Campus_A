<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('caissier','manager');

$id = (int)($_GET['id'] ?? 0);
$cmd = $pdo->prepare("SELECT c.*, t.numero as table_num FROM commandes c LEFT JOIN tables_resto t ON c.table_id=t.id WHERE c.id=?");
$cmd->execute([$id]);
$c = $cmd->fetch();
if (!$c) { flash('error','Commande introuvable'); redirect('caisse/index.php'); }
if ($c['statut']==='payee') { flash('error','Déjà payée'); redirect('caisse/index.php'); }

$items = $pdo->prepare("SELECT ci.*, p.nom as plat_nom FROM commande_items ci JOIN plats p ON ci.plat_id=p.id WHERE commande_id=?");
$items->execute([$id]);
$items = $items->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $remise = (float)($_POST['remise'] ?? 0);
    $totalFinal = max(0, $c['total'] - $remise);
    $numFact = generer_numero('FAC');

    try {
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO factures (numero_facture, commande_id, montant_ht, montant_tva, taux_tva, remise, montant_total, caissier_id) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$numFact, $id, $c['sous_total'], $c['tva'], TVA_RATE, $remise, $totalFinal, user()['id']]);
        $factId = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO paiements (facture_id, mode, montant, reference) VALUES (?,?,?,?)")
            ->execute([$factId, $_POST['mode'], $totalFinal, $_POST['reference'] ?? '']);
        $pdo->prepare("UPDATE commandes SET statut='payee' WHERE id=?")->execute([$id]);
        if ($c['table_id']) $pdo->prepare("UPDATE tables_resto SET statut='libre' WHERE id=?")->execute([$c['table_id']]);
        $pdo->commit();
        flash('success', "Facture $numFact créée.");
        redirect('caisse/facture.php?id='.$factId);
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error','Erreur: '.$e->getMessage());
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-cash"></i> Encaisser <?= e($c['numero_commande']) ?></h1></div>

<div class="row">
    <div class="col-md-7">
        <div class="card p-4">
            <h6>Détails de la commande</h6>
            <p>Table : <strong><?= $c['table_num']?'T'.$c['table_num']:'À emporter' ?></strong></p>
            <table class="table">
                <thead><tr><th>Plat</th><th>Qté</th><th>P.U.</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr><td><?= e($it['plat_nom']) ?></td><td><?= $it['quantite'] ?></td><td><?= format_prix($it['prix_unitaire']) ?></td><td><strong><?= format_prix($it['sous_total']) ?></strong></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <form method="POST">
            <div class="card p-4">
                <h6>Paiement</h6>
                <div class="d-flex justify-content-between"><span>Sous-total HT</span><strong><?= format_prix($c['sous_total']) ?></strong></div>
                <div class="d-flex justify-content-between"><span>TVA <?= TVA_RATE ?>%</span><strong><?= format_prix($c['tva']) ?></strong></div>
                <hr>
                <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong class="text-primary"><?= format_prix($c['total']) ?></strong></div>

                <div class="mt-3 mb-3"><label>Remise (<?= CURRENCY ?>)</label><input type="number" step="0.01" name="remise" class="form-control" value="0" id="remise"></div>

                <div class="mb-3"><label>Mode de paiement *</label>
                    <select name="mode" class="form-select" required>
                        <option value="especes">Espèces</option>
                        <option value="carte">Carte bancaire</option>
                        <option value="cheque">Chèque</option>
                        <option value="en_ligne">Paiement en ligne</option>
                    </select>
                </div>
                <div class="mb-3"><label>Référence (chèque, transaction...)</label><input name="reference" class="form-control"></div>
                <button class="btn btn-primary btn-lg w-100"><i class="bi bi-check-circle"></i> Valider le paiement</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
