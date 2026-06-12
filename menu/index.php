<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager','serveur','cuisine');

$categories = $pdo->query("SELECT * FROM categories ORDER BY ordre")->fetchAll();
$plats = $pdo->query("SELECT p.*, c.nom as cat_nom FROM plats p LEFT JOIN categories c ON p.categorie_id=c.id ORDER BY c.ordre, p.nom")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-card-list"></i> Menu</h1>
    <div>
        <?php if (has_role('manager')): ?>
            <a href="categories.php" class="btn btn-outline-primary"><i class="bi bi-tags"></i> Catégories</a>
            <a href="add_plat.php" class="btn btn-primary"><i class="bi bi-plus"></i> Nouveau plat</a>
        <?php endif; ?>
    </div>
</div>

<?php foreach ($categories as $cat):
    $platsCat = array_filter($plats, fn($p)=>$p['categorie_id']==$cat['id']);
    if (!$platsCat) continue;
?>
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><?= e($cat['nom']) ?> <small class="text-muted">(<?= count($platsCat) ?>)</small></h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php foreach ($platsCat as $p): ?>
                    <div class="col-md-4 mb-3">
                        <div class="plat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="mb-1"><?= e($p['nom']) ?></h6>
                                <span class="plat-prix"><?= format_prix($p['prix']) ?></span>
                            </div>
                            <p class="text-muted small mb-2"><?= e($p['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="bi bi-clock"></i> <?= $p['temps_preparation'] ?> min</small>
                                <div>
                                    <?php if (!$p['disponible']): ?>
                                        <span class="badge bg-danger">Indisponible</span>
                                    <?php endif; ?>
                                    <?php if (has_role('manager')): ?>
                                        <a href="edit_plat.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
