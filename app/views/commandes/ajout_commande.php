<?php
ob_start();
require_once __DIR__ . '/../../controllers/CommandeController.php';
$controller = new CommandeController();

$fournisseurs = $controller->getFournisseurs();
$articles = $controller->getArticles(); // Il faut cette méthode dans le contrôleur

if (isset($_POST['create'])) {
    $id_commande = $controller->create($_POST['fournisseur'], $_POST['articles'], $_POST['quantites']);
    header("Location: dashboard.php?page=details_commande&id=$id_commande");
    exit();
}
?>

<div class="container mt-4">
    <h2>➕ Nouvelle Commande</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Fournisseur</label>
            <select name="fournisseur" class="form-select" required>
                <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id_fournisseur'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <h5>🧾 Articles à commander</h5>
        <div id="articles-container">
            <div class="row mb-2 article-row">
                <div class="col-md-6">
                    <select name="articles[]" class="form-select" required>
                        <option value="">-- Choisir un article --</option>
                        <?php foreach ($articles as $a): ?>
                            <option value="<?= $a['id_article'] ?>"><?= htmlspecialchars($a['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="quantites[]" class="form-control" placeholder="Quantité" required min="1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-row">✖</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-article">➕ Ajouter un article</button>

        <div>
            <button class="btn btn-success" name="create">Créer la commande</button>
            <a href="dashboard.php?page=commandes" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('add-article').addEventListener('click', function () {
        const container = document.getElementById('articles-container');
        const row = container.querySelector('.article-row').cloneNode(true);
        row.querySelectorAll('input').forEach(input => input.value = '');
        container.appendChild(row);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            const rows = document.querySelectorAll('.article-row');
            if (rows.length > 1) {
                e.target.closest('.article-row').remove();
            }
        }
    });
</script>

<?php ob_end_flush(); ?>
