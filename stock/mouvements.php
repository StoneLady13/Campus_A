<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','cuisine');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $ingId = (int)$_POST['ingredient_id'];
    $type = $_POST['type'];
    $qte = (float)$_POST['quantite'];
    if ($type==='entree') {
        $pdo->prepare("UPDATE ingredients SET quantite_stock = quantite_stock + ? WHERE id=?")->execute([$qte, $ingId]);
    } elseif ($type==='sortie') {
        $pdo->prepare("UPDATE ingredients SET quantite_stock = GREATEST(0, quantite_stock - ?) WHERE id=?")->execute([$qte, $ingId]);
    } else {
        $pdo->prepare("UPDATE ingredients SET quantite_stock = ? WHERE id=?")->execute([$qte, $ingId]);
    }
    $pdo->prepare("INSERT INTO mouvements_stock (ingredient_id, type, quantite, motif, user_id) VALUES (?,?,?,?,?)")
        ->execute([$ingId, $type, $qte, $_POST['motif'], user()['id']]);
    flash('success','Mouvement enregistré.');
    redirect('stock/mouvements.php');
}

$ingredients = $pdo->query("SELECT * FROM ingredients ORDER BY nom")->fetchAll();
$mvts = $pdo->query("
    SELECT m.*, i.nom as ingredient_nom, i.unite, u.nom as user_nom, u.prenom as user_prenom
    FROM mouvements_stock m
    JOIN ingredients i ON m.ingredient_id=i.id
    LEFT JOIN users u ON m.user_id=u.id
    ORDER BY m.created_at DESC LIMIT 50
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-arrow-left-right"></i> Mouvements de stock</h1></div>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3">
            <h6>Nouveau mouvement</h6>
            <form method="POST">
                <div class="mb-2"><label>Ingrédient</label>
                    <select name="ingredient_id" class="form-select" required>
                        <option value="">—</option>
                        <?php foreach ($ingredients as $i): ?>
                            <option value="<?= $i['id'] ?>"><?= e($i['nom']) ?> (<?= $i['quantite_stock'] ?> <?= e($i['unite']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label>Type</label>
                    <select name="type" class="form-select" required>
                        <option value="entree">Entrée (réception)</option>
                        <option value="sortie">Sortie (utilisation/perte)</option>
                        <option value="ajustement">Ajustement (inventaire)</option>
                    </select>
                </div>
                <div class="mb-2"><label>Quantité</label><input type="number" step="0.01" name="quantite" class="form-control" required></div>
                <div class="mb-2"><label>Motif</label><input name="motif" class="form-control" placeholder="Ex: Livraison fournisseur, Inventaire..."></div>
                <button class="btn btn-primary w-100 mt-2">Enregistrer</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3">
            <h6>Historique (50 derniers)</h6>
            <table class="table table-sm">
                <thead><tr><th>Date</th><th>Ingrédient</th><th>Type</th><th>Quantité</th><th>Motif</th><th>Par</th></tr></thead>
                <tbody>
                <?php foreach ($mvts as $m): ?>
                    <tr>
                        <td><small><?= format_date($m['created_at'],true) ?></small></td>
                        <td><?= e($m['ingredient_nom']) ?></td>
                        <td><?= badge_statut($m['type']) ?></td>
                        <td><?= $m['quantite'] ?> <?= e($m['unite']) ?></td>
                        <td><small><?= e($m['motif']) ?></small></td>
                        <td><small><?= e($m['user_prenom']) ?></small></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
