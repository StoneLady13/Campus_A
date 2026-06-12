<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

// Filtres
$mois = $_GET['mois'] ?? date('Y-m');
$cat  = $_GET['categorie'] ?? '';

$debut = new DateTime($mois . '-01');
$fin   = (clone $debut)->modify('last day of this month');

$sql = "SELECT d.*, u.prenom, u.nom FROM depenses d LEFT JOIN users u ON d.user_id=u.id WHERE date_depense BETWEEN ? AND ?";
$params = [$debut->format('Y-m-d'), $fin->format('Y-m-d')];
if ($cat) { $sql .= " AND categorie=?"; $params[] = $cat; }
$sql .= " ORDER BY date_depense DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$depenses = $stmt->fetchAll();

$total = array_sum(array_column($depenses, 'montant'));

require __DIR__ . '/../includes/header.php';
function categorie_label($c) {
    return ['salaires'=>'Salaires','loyer'=>'Loyer','charges'=>'Charges','marketing'=>'Marketing','equipement'=>'Equipement','entretien'=>'Entretien','taxes'=>'Taxes','autres'=>'Autres'][$c] ?? $c;
}
?>
<div class="page-header">
    <h1><i class="bi bi-receipt"></i> Dépenses</h1>
    <div>
        <a href="index.php" class="btn btn-outline-primary"><i class="bi bi-graph-up"></i>&nbsp; Tableau financier</a>
        <a href="depense_new.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i>&nbsp; Nouvelle dépense</a>
    </div>
</div>

<div class="card p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Mois</label><input type="month" name="mois" value="<?= e($mois) ?>" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">Toutes</option>
                <?php foreach (['salaires','loyer','charges','marketing','equipement','entretien','taxes','autres'] as $c): ?>
                    <option value="<?= $c ?>" <?= $cat===$c?'selected':'' ?>><?= categorie_label($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filtrer</button></div>
        <div class="col-md-4 text-end">
            <small class="text-uppercase-tracked text-muted">Total filtré</small>
            <div class="font-serif" style="font-size:1.5rem;color:var(--brick)"><?= format_prix($total) ?></div>
        </div>
    </form>
</div>

<div class="card">
    <?php if (!$depenses): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-receipt"></i></div>
            <h3>Aucune dépense</h3>
            <p>Aucune dépense enregistrée pour ce mois.</p>
            <a href="depense_new.php" class="btn btn-primary">Ajouter une dépense</a>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Date</th><th>Catégorie</th><th>Libellé</th><th>Mode</th><th>Auteur</th><th class="text-end">Montant</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($depenses as $d): ?>
                <tr>
                    <td><?= format_date($d['date_depense']) ?></td>
                    <td><span class="badge bg-secondary"><?= categorie_label($d['categorie']) ?></span></td>
                    <td><strong><?= e($d['libelle']) ?></strong><?php if ($d['notes']): ?><br><small class="text-muted"><?= e($d['notes']) ?></small><?php endif; ?></td>
                    <td><?= badge_statut($d['mode_paiement']) ?></td>
                    <td><?= e(trim(($d['prenom']??'').' '.($d['nom']??'')) ?: '—') ?></td>
                    <td class="text-end"><strong style="color:var(--brick)"><?= format_prix($d['montant']) ?></strong></td>
                    <td>
                        <a href="depense_edit.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                        <a href="depense_edit.php?id=<?= $d['id'] ?>&delete=1" data-confirm="Supprimer cette dépense ?" class="btn btn-sm btn-outline-secondary btn-icon"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background:var(--cream-soft)">
                    <td colspan="5" class="text-end"><strong>TOTAL</strong></td>
                    <td class="text-end"><strong class="font-serif" style="font-size:1.2rem;color:var(--brick)"><?= format_prix($total) ?></strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
