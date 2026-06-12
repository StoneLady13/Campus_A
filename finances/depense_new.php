<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('manager');

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $categorie = $_POST['categorie'] ?? '';
    $libelle   = trim($_POST['libelle'] ?? '');
    $montant   = (float)str_replace(',', '.', $_POST['montant'] ?? '0');
    $date      = $_POST['date_depense'] ?? '';
    $mode      = $_POST['mode_paiement'] ?? 'virement';
    $ref       = trim($_POST['reference'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');

    $cats = ['salaires','loyer','charges','marketing','equipement','entretien','taxes','autres'];

    if (!$libelle || $montant <= 0 || !$date || !in_array($categorie, $cats, true)) {
        $error = 'Veuillez remplir tous les champs obligatoires avec des valeurs valides.';
    } else {
        $pdo->prepare("INSERT INTO depenses (categorie, libelle, montant, date_depense, mode_paiement, reference, user_id, notes) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$categorie, $libelle, $montant, $date, $mode, $ref, user()['id'], $notes]);
        flash('success', "Dépense « $libelle » enregistrée (" . format_prix($montant) . ").");
        redirect('finances/depenses.php');
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><i class="bi bi-plus-circle"></i> Nouvelle dépense</h1>
    <a href="depenses.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>&nbsp; Retour</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Catégorie *</label>
                        <select name="categorie" class="form-select" required>
                            <option value="">— Sélectionner —</option>
                            <option value="salaires">Salaires</option>
                            <option value="loyer">Loyer</option>
                            <option value="charges">Charges (EDF, eau, internet…)</option>
                            <option value="marketing">Marketing / Publicité</option>
                            <option value="equipement">Equipement / Mobilier</option>
                            <option value="entretien">Entretien / Réparation</option>
                            <option value="taxes">Taxes / URSSAF</option>
                            <option value="autres">Autres</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date *</label>
                        <input type="date" name="date_depense" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Libellé *</label>
                    <input type="text" name="libelle" class="form-control" required placeholder="Ex: Loyer mai 2026" value="<?= e($_POST['libelle'] ?? '') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Montant (<?= CURRENCY ?>) *</label>
                        <input type="number" step="0.01" min="0" name="montant" class="form-control" required value="<?= e($_POST['montant'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Mode de paiement</label>
                        <select name="mode_paiement" class="form-select">
                            <option value="virement">Virement</option>
                            <option value="mobile_money">Mobile Money (MoMo / Orange Money)</option>
                            <option value="especes">Espèces</option>
                            <option value="prelevement">Prélèvement</option>
                            <option value="carte">Carte bancaire</option>
                            <option value="cheque">Chèque</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Référence (n° facture, chèque…)</label>
                    <input type="text" name="reference" class="form-control" value="<?= e($_POST['reference'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?= e($_POST['notes'] ?? '') ?></textarea>
                </div>

                <button class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i>&nbsp; Enregistrer la dépense</button>
                <a href="depenses.php" class="btn btn-outline-secondary btn-lg">Annuler</a>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
