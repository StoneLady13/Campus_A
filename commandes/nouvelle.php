<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur');

$tables = $pdo->query("SELECT * FROM tables_resto ORDER BY numero")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories WHERE actif=1 ORDER BY ordre")->fetchAll();
$plats = $pdo->query("SELECT * FROM plats WHERE disponible=1 ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $items = json_decode($_POST['items'] ?? '[]', true);
    if (!$items) { flash('error','Ajoutez au moins un plat.'); redirect('commandes/nouvelle.php'); }

    try {
        $pdo->beginTransaction();
        $sousTotal = 0;
        foreach ($items as $it) { $sousTotal += $it['prix'] * $it['quantite']; }
        $tva = round($sousTotal * (TVA_RATE/100), 2);
        $total = $sousTotal + $tva;
        $numero = generer_numero('CMD');

        $stmt = $pdo->prepare("INSERT INTO commandes (numero_commande, table_id, serveur_id, type, statut, sous_total, tva, total, notes) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $numero, $_POST['table_id'] ?: null, user()['id'],
            $_POST['type'] ?? 'sur_place', 'en_attente',
            $sousTotal, $tva, $total, $_POST['notes'] ?? ''
        ]);
        $cmdId = $pdo->lastInsertId();

        $stItem = $pdo->prepare("INSERT INTO commande_items (commande_id, plat_id, quantite, prix_unitaire, sous_total, notes) VALUES (?,?,?,?,?,?)");
        foreach ($items as $it) {
            $stItem->execute([$cmdId, $it['id'], $it['quantite'], $it['prix'], $it['prix']*$it['quantite'], $it['notes']??'']);
            // Decremente le stock automatiquement
            $ingr = $pdo->prepare("SELECT ingredient_id, quantite FROM plat_ingredient WHERE plat_id=?");
            $ingr->execute([$it['id']]);
            foreach ($ingr as $ing) {
                $qte = $ing['quantite'] * $it['quantite'];
                $pdo->prepare("UPDATE ingredients SET quantite_stock = GREATEST(0, quantite_stock - ?) WHERE id=?")->execute([$qte, $ing['ingredient_id']]);
                $pdo->prepare("INSERT INTO mouvements_stock (ingredient_id, type, quantite, motif, user_id) VALUES (?,?,?,?,?)")
                    ->execute([$ing['ingredient_id'], 'sortie', $qte, "Commande $numero", user()['id']]);
            }
        }

        if (!empty($_POST['table_id'])) {
            $pdo->prepare("UPDATE tables_resto SET statut='occupee' WHERE id=?")->execute([$_POST['table_id']]);
        }

        $pdo->commit();
        flash('success', "Commande $numero créée.");
        redirect('commandes/view.php?id='.$cmdId);
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error','Erreur: '.$e->getMessage());
        redirect('commandes/nouvelle.php');
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1><i class="bi bi-plus-circle"></i> Nouvelle commande</h1></div>

<form method="POST" id="cmd-form">
<div class="row">
    <div class="col-lg-8">
        <div class="card p-3 mb-3">
            <h6>Plats disponibles</h6>
            <ul class="nav nav-tabs mb-3" id="cat-tabs">
                <?php foreach ($categories as $i=>$c): ?>
                    <li class="nav-item"><a class="nav-link <?= $i===0?'active':'' ?>" data-bs-toggle="tab" href="#cat<?= $c['id'] ?>"><?= e($c['nom']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="tab-content">
                <?php foreach ($categories as $i=>$c): ?>
                    <div class="tab-pane <?= $i===0?'show active':'' ?>" id="cat<?= $c['id'] ?>">
                        <div class="menu-grid">
                            <?php foreach (array_filter($plats, fn($p)=>$p['categorie_id']==$c['id']) as $p): ?>
                                <div class="plat-card" onclick="addPlat(<?= $p['id'] ?>, '<?= e(addslashes($p['nom'])) ?>', <?= $p['prix'] ?>)">
                                    <div class="fw-bold"><?= e($p['nom']) ?></div>
                                    <div class="text-muted small"><?= e($p['description']) ?></div>
                                    <div class="plat-prix mt-2"><?= format_prix($p['prix']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h6>Détails</h6>
            <div class="mb-2"><label>Table</label>
                <select name="table_id" class="form-select">
                    <option value="">— Aucune (à emporter) —</option>
                    <?php $sel=(int)($_GET['table_id']??0); foreach ($tables as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $sel==$t['id']?'selected':'' ?>>T<?= $t['numero'] ?> (<?= e($t['emplacement']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2"><label>Type</label>
                <select name="type" class="form-select">
                    <option value="sur_place">Sur place</option><option value="emporter">À emporter</option><option value="livraison">Livraison</option>
                </select>
            </div>
            <div class="mb-2"><label>Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="card p-3">
            <h6>Panier</h6>
            <div id="panier" class="mb-3"><p class="text-muted small text-center">Aucun plat sélectionné</p></div>
            <hr>
            <div class="d-flex justify-content-between"><span>Sous-total</span><strong id="sub">0,00 <?= CURRENCY ?></strong></div>
            <div class="d-flex justify-content-between"><span>TVA (<?= TVA_RATE ?>%)</span><strong id="tva">0,00 <?= CURRENCY ?></strong></div>
            <div class="d-flex justify-content-between fs-5 mt-2"><strong>TOTAL</strong><strong id="total" class="text-primary">0,00 <?= CURRENCY ?></strong></div>
            <input type="hidden" name="items" id="items-input">
            <button type="submit" class="btn btn-primary w-100 mt-3" id="btn-valider" disabled>Valider la commande</button>
        </div>
    </div>
</div>
</form>

<script>
const TVA = <?= TVA_RATE ?>;
const CURRENCY = '<?= CURRENCY ?>';
let panier = [];

function addPlat(id, nom, prix) {
    const existing = panier.find(p => p.id===id);
    if (existing) existing.quantite++;
    else panier.push({id, nom, prix, quantite:1, notes:''});
    render();
}
function changeQte(id, delta) {
    const p = panier.find(x=>x.id===id);
    if (!p) return;
    p.quantite += delta;
    if (p.quantite<=0) panier = panier.filter(x=>x.id!==id);
    render();
}
function render() {
    const div = document.getElementById('panier');
    if (panier.length===0) {
        div.innerHTML='<p class="text-muted small text-center">Aucun plat sélectionné</p>';
        document.getElementById('btn-valider').disabled=true;
    } else {
        div.innerHTML = panier.map(p=>`
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <div><strong>${p.nom}</strong><br><small>${(p.prix*p.quantite).toFixed(2)} ${CURRENCY}</small></div>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeQte(${p.id},-1)">-</button>
                    <span class="mx-2">${p.quantite}</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeQte(${p.id},1)">+</button>
                </div>
            </div>`).join('');
        document.getElementById('btn-valider').disabled=false;
    }
    const sub = panier.reduce((s,p)=>s+p.prix*p.quantite,0);
    const tva = sub * TVA/100;
    document.getElementById('sub').textContent = sub.toFixed(2)+' '+CURRENCY;
    document.getElementById('tva').textContent = tva.toFixed(2)+' '+CURRENCY;
    document.getElementById('total').textContent = (sub+tva).toFixed(2)+' '+CURRENCY;
    document.getElementById('items-input').value = JSON.stringify(panier);
}
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
