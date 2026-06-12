<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('caissier','manager');

$id = (int)($_GET['id'] ?? 0);
$f = $pdo->prepare("
    SELECT f.*, c.numero_commande, c.type, t.numero as table_num,
           u.nom as caissier_nom, u.prenom as caissier_prenom,
           p.mode as paiement_mode, p.reference
    FROM factures f
    JOIN commandes c ON f.commande_id=c.id
    LEFT JOIN tables_resto t ON c.table_id=t.id
    LEFT JOIN users u ON f.caissier_id=u.id
    LEFT JOIN paiements p ON p.facture_id=f.id
    WHERE f.id=?
");
$f->execute([$id]);
$fact = $f->fetch();
if (!$fact) { flash('error','Facture introuvable'); redirect('caisse/factures.php'); }

$items = $pdo->prepare("SELECT ci.*, p.nom as plat_nom FROM commande_items ci JOIN plats p ON ci.plat_id=p.id WHERE ci.commande_id=?");
$items->execute([$fact['commande_id']]);
$items = $items->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-receipt-cutoff"></i> <?= e($fact['numero_facture']) ?></h1>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Imprimer</button>
</div>

<style>@media print { .sidebar, .page-header button, .alert { display:none !important; } .main-content { padding:0 } }</style>

<div class="card p-5" style="max-width:700px;margin:auto">
    <div class="text-center mb-4">
        <h2 style="color:var(--primary)"><?= e(APP_NAME) ?></h2>
        <small>Facture <?= e($fact['numero_facture']) ?></small>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <strong>Date :</strong> <?= format_date($fact['created_at'], true) ?><br>
            <strong>Commande :</strong> <?= e($fact['numero_commande']) ?><br>
            <strong>Type :</strong> <?= str_replace('_',' ',e($fact['type'])) ?>
        </div>
        <div class="col-6 text-end">
            <strong>Table :</strong> <?= $fact['table_num']?'T'.$fact['table_num']:'Emporter' ?><br>
            <strong>Caissier :</strong> <?= e($fact['caissier_prenom'].' '.$fact['caissier_nom']) ?>
        </div>
    </div>

    <table class="table">
        <thead><tr><th>Article</th><th>Qté</th><th>P.U.</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr><td><?= e($it['plat_nom']) ?></td><td><?= $it['quantite'] ?></td><td><?= format_prix($it['prix_unitaire']) ?></td><td class="text-end"><?= format_prix($it['sous_total']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-end">
        <table style="min-width:300px">
            <tr><td>Sous-total HT :</td><td class="text-end"><?= format_prix($fact['montant_ht']) ?></td></tr>
            <tr><td>TVA <?= $fact['taux_tva'] ?>% :</td><td class="text-end"><?= format_prix($fact['montant_tva']) ?></td></tr>
            <?php if ($fact['remise']>0): ?><tr><td>Remise :</td><td class="text-end text-danger">- <?= format_prix($fact['remise']) ?></td></tr><?php endif; ?>
            <tr style="font-size:1.3rem"><td><strong>TOTAL TTC :</strong></td><td class="text-end"><strong style="color:var(--primary)"><?= format_prix($fact['montant_total']) ?></strong></td></tr>
            <tr><td>Mode paiement :</td><td class="text-end"><?= str_replace('_',' ',e($fact['paiement_mode'])) ?></td></tr>
        </table>
    </div>

    <div class="text-center mt-4 pt-4 border-top">
        <p class="text-muted">Merci de votre visite ! À bientôt.</p>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
