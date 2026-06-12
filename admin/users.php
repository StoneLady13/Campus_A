<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['toggle'])) {
        $pdo->prepare("UPDATE users SET actif = NOT actif WHERE id=?")->execute([(int)$_POST['toggle']]);
        flash('success','Statut modifié.');
    } elseif (!empty($_POST['id'])) {
        $sql = "UPDATE users SET nom=?, prenom=?, email=?, role=?, telephone=?";
        $params = [$_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['role'], $_POST['telephone']];
        if (!empty($_POST['password'])) {
            $sql .= ", password=?";
            $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id=?";
        $params[] = $_POST['id'];
        $pdo->prepare($sql)->execute($params);
        flash('success','Utilisateur mis à jour.');
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (nom, prenom, email, password, role, telephone) VALUES (?,?,?,?,?,?)")
            ->execute([$_POST['nom'], $_POST['prenom'], $_POST['email'], $hash, $_POST['role'], $_POST['telephone']]);
        flash('success','Utilisateur créé.');
    }
    redirect('admin/users.php');
}

$users = $pdo->query("SELECT * FROM users ORDER BY role, nom")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-people"></i> Utilisateurs</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add"><i class="bi bi-plus"></i> Nouveau</button>
</div>

<div class="card p-3">
    <table class="table">
        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Téléphone</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= e($u['prenom'].' '.$u['nom']) ?></strong></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge bg-secondary"><?= e(role_label($u['role'])) ?></span></td>
                <td><?= e($u['telephone']) ?></td>
                <td><?= $u['actif']?'<span class="badge bg-success">Actif</span>':'<span class="badge bg-danger">Désactivé</span>' ?></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit-<?= $u['id'] ?>"><i class="bi bi-pencil"></i></button>
                    <form method="POST" class="d-inline"><input type="hidden" name="toggle" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-outline-warning" data-confirm="Changer le statut ?"><i class="bi bi-toggle-on"></i></button></form>
                </td>
            </tr>
            <div class="modal fade" id="edit-<?= $u['id'] ?>">
                <div class="modal-dialog"><div class="modal-content"><form method="POST">
                    <div class="modal-header"><h5>Modifier <?= e($u['prenom']) ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <div class="row">
                            <div class="col-6 mb-2"><label>Prénom</label><input name="prenom" class="form-control" value="<?= e($u['prenom']) ?>" required></div>
                            <div class="col-6 mb-2"><label>Nom</label><input name="nom" class="form-control" value="<?= e($u['nom']) ?>" required></div>
                        </div>
                        <div class="mb-2"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($u['email']) ?>" required></div>
                        <div class="row">
                            <div class="col-6 mb-2"><label>Rôle</label>
                                <select name="role" class="form-select">
                                    <?php foreach (['manager','serveur','cuisine','caissier','client'] as $r): ?>
                                        <option value="<?= $r ?>" <?= $u['role']==$r?'selected':'' ?>><?= role_label($r) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6 mb-2"><label>Téléphone</label><input name="telephone" class="form-control" value="<?= e($u['telephone']) ?>"></div>
                        </div>
                        <div class="mb-2"><label>Nouveau mot de passe (laisser vide pour ne pas changer)</label><input type="password" name="password" class="form-control"></div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
                </form></div></div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="add">
    <div class="modal-dialog"><div class="modal-content"><form method="POST">
        <div class="modal-header"><h5>Nouvel utilisateur</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row">
                <div class="col-6 mb-2"><label>Prénom *</label><input name="prenom" class="form-control" required></div>
                <div class="col-6 mb-2"><label>Nom *</label><input name="nom" class="form-control" required></div>
            </div>
            <div class="mb-2"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
            <div class="row">
                <div class="col-6 mb-2"><label>Rôle *</label>
                    <select name="role" class="form-select" required>
                        <option value="serveur">Serveur</option>
                        <option value="cuisine">Cuisine</option>
                        <option value="caissier">Caissier</option>
                        <option value="manager">Manager</option>
                        <option value="client">Client</option>
                    </select>
                </div>
                <div class="col-6 mb-2"><label>Téléphone</label><input name="telephone" class="form-control"></div>
            </div>
            <div class="mb-2"><label>Mot de passe *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Créer</button></div>
    </form></div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
