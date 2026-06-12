<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur');

// Action sur reservation
if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['action'])) {
    $rid = (int)$_POST['id'];
    if ($_POST['action']==='confirmer') {
        $pdo->prepare("UPDATE reservations SET statut='confirmee' WHERE id=?")->execute([$rid]);
        $res = $pdo->prepare("SELECT table_id FROM reservations WHERE id=?"); $res->execute([$rid]); $r = $res->fetch();
        if ($r && $r['table_id']) $pdo->prepare("UPDATE tables_resto SET statut='reservee' WHERE id=?")->execute([$r['table_id']]);
        flash('success','Réservation confirmée.');
    } elseif ($_POST['action']==='annuler') {
        $pdo->prepare("UPDATE reservations SET statut='annulee' WHERE id=?")->execute([$rid]);
        flash('success','Réservation annulée.');
    } elseif ($_POST['action']==='terminer') {
        $pdo->prepare("UPDATE reservations SET statut='terminee' WHERE id=?")->execute([$rid]);
        flash('success','Réservation terminée.');
    }
    redirect('tables/reservations.php');
}

$filter = $_GET['filter'] ?? 'a_venir';
$where = match($filter) {
    'a_venir' => "WHERE date_reservation >= CURDATE() AND r.statut IN ('en_attente','confirmee')",
    'aujourdhui' => "WHERE date_reservation = CURDATE()",
    'passees' => "WHERE date_reservation < CURDATE() OR r.statut IN ('terminee','annulee')",
    default => '',
};
$reservations = $pdo->query("
    SELECT r.*, t.numero as table_num
    FROM reservations r
    LEFT JOIN tables_resto t ON r.table_id = t.id
    $where
    ORDER BY date_reservation ASC, heure_reservation ASC
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-calendar-check"></i> Réservations</h1>
    <a href="reservation_new.php" class="btn btn-primary"><i class="bi bi-plus"></i> Nouvelle réservation</a>
</div>

<div class="mb-3">
    <a href="?filter=a_venir" class="btn btn-sm <?= $filter==='a_venir'?'btn-primary':'btn-outline-primary' ?>">À venir</a>
    <a href="?filter=aujourdhui" class="btn btn-sm <?= $filter==='aujourdhui'?'btn-primary':'btn-outline-primary' ?>">Aujourd'hui</a>
    <a href="?filter=passees" class="btn btn-sm <?= $filter==='passees'?'btn-primary':'btn-outline-primary' ?>">Passées</a>
    <a href="?filter=tout" class="btn btn-sm <?= $filter==='tout'?'btn-primary':'btn-outline-primary' ?>">Toutes</a>
</div>

<div class="card p-3">
<?php if (!$reservations): ?>
    <p class="text-muted text-center py-4">Aucune réservation.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>Client</th><th>Date / Heure</th><th>Personnes</th><th>Table</th><th>Téléphone</th><th>Statut</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($reservations as $r): ?>
            <tr>
                <td><strong><?= e($r['nom_client']) ?></strong><br><small><?= e($r['email']) ?></small></td>
                <td><?= format_date($r['date_reservation']) ?><br><small><?= substr($r['heure_reservation'],0,5) ?></small></td>
                <td><i class="bi bi-people"></i> <?= $r['nb_personnes'] ?></td>
                <td><?= $r['table_num'] ? 'T'.$r['table_num'] : '<span class="text-muted">À attribuer</span>' ?></td>
                <td><?= e($r['telephone']) ?></td>
                <td><?= badge_statut($r['statut']) ?></td>
                <td>
                    <?php if ($r['statut']==='en_attente'): ?>
                        <form method="POST" class="d-inline"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="confirmer"><button class="btn btn-sm btn-success" title="Confirmer"><i class="bi bi-check"></i></button></form>
                    <?php endif; ?>
                    <?php if (in_array($r['statut'],['en_attente','confirmee'])): ?>
                        <form method="POST" class="d-inline"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="annuler"><button class="btn btn-sm btn-danger" title="Annuler" data-confirm="Annuler cette réservation ?"><i class="bi bi-x"></i></button></form>
                    <?php endif; ?>
                    <?php if ($r['statut']==='confirmee'): ?>
                        <form method="POST" class="d-inline"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="action" value="terminer"><button class="btn btn-sm btn-secondary" title="Terminer"><i class="bi bi-check2-all"></i></button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
