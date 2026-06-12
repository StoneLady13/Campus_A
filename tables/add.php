<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("INSERT INTO tables_resto (numero, capacite, emplacement, statut) VALUES (?,?,?,?)")
        ->execute([$_POST['numero'], $_POST['capacite'], $_POST['emplacement'], $_POST['statut']]);
    flash('success', 'Table ajoutée.');
    redirect('tables/index.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Nouvelle table</h1></div>
<div class="card p-4" style="max-width:600px">
    <form method="POST">
        <div class="mb-3"><label>Numéro</label><input type="number" name="numero" class="form-control" required></div>
        <div class="mb-3"><label>Capacité (personnes)</label><input type="number" name="capacite" class="form-control" value="4" required></div>
        <div class="mb-3"><label>Emplacement</label><input type="text" name="emplacement" class="form-control" placeholder="Ex: Terrasse, Salle principale, VIP..."></div>
        <div class="mb-3"><label>Statut</label>
            <select name="statut" class="form-select">
                <option value="libre">Libre</option><option value="occupee">Occupée</option>
                <option value="reservee">Réservée</option><option value="hors_service">Hors service</option>
            </select>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
