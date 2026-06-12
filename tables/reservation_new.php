<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur');

$tables = $pdo->query("SELECT * FROM tables_resto ORDER BY numero")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("INSERT INTO reservations (nom_client, telephone, email, table_id, date_reservation, heure_reservation, nb_personnes, statut, notes) VALUES (?,?,?,?,?,?,?,?,?)")
        ->execute([
            $_POST['nom_client'], $_POST['telephone'], $_POST['email'],
            $_POST['table_id'] ?: null, $_POST['date_reservation'], $_POST['heure_reservation'],
            $_POST['nb_personnes'], 'confirmee', $_POST['notes']
        ]);
    flash('success','Réservation enregistrée.');
    redirect('tables/reservations.php');
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Nouvelle réservation</h1></div>
<div class="card p-4" style="max-width:700px">
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3"><label>Nom du client *</label><input name="nom_client" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label>Téléphone *</label><input name="telephone" class="form-control" required></div>
        </div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Date *</label><input type="date" name="date_reservation" class="form-control" required min="<?= date('Y-m-d') ?>"></div>
            <div class="col-md-4 mb-3"><label>Heure *</label><input type="time" name="heure_reservation" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label>Personnes *</label><input type="number" name="nb_personnes" class="form-control" value="2" min="1" required></div>
        </div>
        <div class="mb-3"><label>Table</label>
            <select name="table_id" class="form-select">
                <option value="">— À attribuer plus tard —</option>
                <?php foreach ($tables as $t): ?>
                    <option value="<?= $t['id'] ?>">T<?= $t['numero'] ?> (<?= $t['capacite'] ?> pers, <?= e($t['emplacement']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="reservations.php" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
