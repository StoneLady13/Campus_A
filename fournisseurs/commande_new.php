<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$fournisseurs = $pdo->query("SELECT * FROM fournisseurs WHERE actif=1 ORDER BY nom")->fetchAll();
$ingredients = $pdo->query("SELECT * FROM ingredients ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $items = json_decode($_POST['items'] ?? '[]', true);
    if (!$items) { flash('error','Ajoutez au moins un ingrédient.'); redirect('fournisseurs/commande_new.php'); }

    $pdo->beginTransaction();
    $numero = generer_numero('FRN');
    $total = 0;
    foreach ($items as $it) $total += $it['quantite'] * $it['prix'];

    $pdo->prepare("INSERT INTO commandes_fournisseurs (numero, fournisseur_id, date_commande, date_livraison_prevue, statut, total, notes, user_id) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$numero, $_POST['fournisseur_id'], date('Y-m-d'), $_POST['date_livraison_prevue'] ?: null, 'commandee', $total, $_POST['notes'], user()['id']]);
    $cmdId = $pdo->lastInsertId();
    $st = $pdo->prepare("INSERT INTO commande_fournisseur_items (commande_fournisseur_id, ingredient_id, quantite, prix_unitaire, sous_total) VALUES (?,?,?,?,?)");
    foreach ($items as $it) {
        $st->execute([$cmdId, $it['id'], $it['quantite'], $it['prix'], $it['quantite']*$it['prix']]);
    }
    $pdo->commit();
    flash('success', "Commande $numero créée.");
    redirect('fournisseurs/commandes.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Nouvelle commande fournisseur</h1></div>

<form method="POST">
<div class="row">
    <div class="col-lg-8">
        <div class="card p-3 mb-3">
            <h6>Ingrédients disponibles</h6>
            <div class="row">
                <?php foreach ($ingredients as $i): ?>
                    <div class="col-md-4 mb-2">
                        <div class="plat-card" onclick="addItem(<?= $i['id'] ?>, '<?= e(addslashes($i['nom'])) ?>', <?= $i['prix_unitaire'] ?>, '<?= e($i['unite']) ?>')">
                            <strong><?= e($i['nom']) ?></strong><br>
                            <small class="text-muted">Stock : <?= $i['quantite_stock'] ?> <?= e($i['unite']) ?></small><br>
                            <span class="plat-prix"><?= format_prix($i['prix_unitaire']) ?> / <?= e($i['unite']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <div class="mb-2"><label>Fournisseur *</label>
                <select name="fournisseur_id" class="form-select" required>
                    <option value="">—</option>
                    <?php foreach ($fournisseurs as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['nom']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2"><label>Livraison prévue</label><input type="date" name="date_livraison_prevue" class="form-control"></div>
            <div class="mb-2"><label>Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="card p-3">
            <h6>Panier</h6>
            <div id="panier"><p class="text-muted small text-center">Aucun ingrédient</p></div>
            <hr>
            <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong id="total" class="text-primary">0,00 <?= CURRENCY ?></strong></div>
            <input type="hidden" name="items" id="items-input">
            <button type="submit" class="btn btn-primary w-100 mt-3" id="btn-valider" disabled>Passer commande</button>
        </div>
    </div>
</div>
</form>

<script>
const CURRENCY = '<?= CURRENCY ?>';
let panier = [];
function addItem(id, nom, prix, unite) {
    const exist = panier.find(p=>p.id===id);
    if (exist) exist.quantite++;
    else panier.push({id, nom, prix, unite, quantite:1});
    render();
}
function changeQte(id, val) { const p = panier.find(x=>x.id===id); if (p) { p.quantite=Math.max(0, parseFloat(val)||0); if (p.quantite<=0) panier=panier.filter(x=>x.id!==id); render(); } }
function render() {
    const div = document.getElementById('panier');
    if (!panier.length) { div.innerHTML='<p class="text-muted small text-center">Aucun ingrédient</p>'; document.getElementById('btn-valider').disabled=true; }
    else {
        div.innerHTML = panier.map(p=>`
            <div class="mb-2 pb-2 border-bottom">
                <strong>${p.nom}</strong> <small class="text-muted">(${p.prix.toFixed(2)} ${CURRENCY}/${p.unite})</small>
                <div class="d-flex align-items-center mt-1">
                    <input type="number" step="0.01" class="form-control form-control-sm" value="${p.quantite}" onchange="changeQte(${p.id}, this.value)" style="width:80px">
                    <span class="ms-2">${p.unite}</span>
                    <span class="ms-auto"><strong>${(p.quantite*p.prix).toFixed(2)} ${CURRENCY}</strong></span>
                </div>
            </div>`).join('');
        document.getElementById('btn-valider').disabled=false;
    }
    const total = panier.reduce((s,p)=>s+p.prix*p.quantite,0);
    document.getElementById('total').textContent = total.toFixed(2)+' '+CURRENCY;
    document.getElementById('items-input').value = JSON.stringify(panier);
}
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
