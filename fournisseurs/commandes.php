<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['action'])) {
    $cmdId = (int)$_POST['id'];
    if ($_POST['action']==='livrer') {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE commandes_fournisseurs SET statut='livree' WHERE id=?")->execute([$cmdId]);
        // Mise a jour stock
        $items = $pdo->prepare("SELECT * FROM commande_fournisseur_items WHERE commande_fournisseur_id=?");
        $items->execute([$cmdId]);
        foreach ($items as $it) {
            $pdo->prepare("UPDATE ingredients SET quantite_stock = quantite_stock + ? WHERE id=?")
                ->execute([$it['quantite'], $it['ingredient_id']]);
            $pdo->prepare("INSERT INTO mouvements_stock (ingredient_id, type, quantite, motif, user_id) VALUES (?,?,?,?,?)")
                ->execute([$it['ingredient_id'], 'entree', $it['quantite'], "Livraison cmd fourn #$cmdId", user()['id']]);
        }
        $pdo->commit();
        flash('success','Livraison enregistrée, stock mis à jour.');
    } elseif ($_POST['action']==='annuler') {
        $pdo->prepare("UPDATE commandes_fournisseurs SET statut='annulee' WHERE id=?")->execute([$cmdId]);
        flash('success','Commande annulée.');
    }
    redirect('fournisseurs/commandes.php');
}

$commandes = $pdo->query("
    SELECT cf.*, f.nom as fournisseur_nom
    FROM commandes_fournisseurs cf
    JOIN fournisseurs f ON cf.fournisseur_id=f.id
    ORDER BY cf.created_at DESC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-receipt"></i> Commandes fournisseurs</h1>
    <a href="commande_new.php" class="btn btn-primary"><i class="bi bi-plus"></i> Nouvelle commande</a>
</div>

<div class="card p-3">
<?php if (!$commandes): ?>
    <p class="text-muted text-center py-4">Aucune commande fournisseur.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>N°</th><th>Fournisseur</th><th>Date</th><th>Livraison prévue</th><th>Total</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($commandes as $c): ?>
            <tr>
                <td><strong><?= e($c['numero']) ?></strong></td>
                <td><?= e($c['fournisseur_nom']) ?></td>
                <td><?= format_date($c['date_commande']) ?></td>
                <td><?= format_date($c['date_livraison_prevue']) ?></td>
                <td><strong><?= format_prix($c['total']) ?></strong></td>
                <td><?= badge_statut($c['statut']) ?></td>
                <td>
                    <?php if (in_array($c['statut'],['en_attente','commandee'])): ?>
                        <form method="POST" class="d-inline"><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="action" value="livrer"><button class="btn btn-sm btn-success" data-confirm="Confirmer la livraison ? Le stock sera mis à jour."><i class="bi bi-check"></i> Livrée</button></form>
                        <form method="POST" class="d-inline"><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="action" value="annuler"><button class="btn btn-sm btn-outline-danger" data-confirm="Annuler ?"><i class="bi bi-x"></i></button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
