<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';
require_once __DIR__ . '/../../models/Categorie.php';

$controller = new ArticleController();
$modelCategorie = new Categorie();

$stocks = $controller->getStocks();
$fournisseurs = $controller->getFournisseurs();
$categories = $modelCategorie->getAll();

if (isset($_POST['create'])) {
    $controller->insert(
        $_POST['nom'],
        $_POST['reference'],
        $_POST['quantite'],
        $_POST['date_expiration'],
        $_POST['etat'],
        $_POST['stock'],
        $_POST['fournisseur'],
        $_POST['categorie'] ?? null // 🟡 Nouveau paramètre : id_categorie
    );
    echo "<script>
        alert('Article ajouté avec succès !');
        window.location.href='dashboard.php?page=articles';
    </script>";
}
?>

<div class="container mt-4">
    <h3>➕ Ajouter un Article</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Nom de l'article</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Référence</label>
            <input type="text" name="reference" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Date d'expiration</label>
            <input type="date" name="date_expiration" class="form-control">
        </div>

        <div class="mb-3">
            <label>État</label>
            <select name="etat" class="form-select" required>
                <option value="Neuf">Neuf</option>
                <option value="Défectueux">Défectueux</option>
                <option value="Périmé">Périmé</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_categorie'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <select name="stock" class="form-select" required>
                <?php foreach ($stocks as $s): ?>
                    <option value="<?= $s['id_stock'] ?>">
                        <?= "Stock #" . $s['id_stock'] ?> (Min: <?= $s['seuil_min'] ?> - Max: <?= $s['seuil_max'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Fournisseur</label>
            <select name="fournisseur" class="form-select" required>
                <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id_fournisseur'] ?>"><?= htmlspecialchars($f['nom']) ?> (<?= $f['contact'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-success" name="create">Enregistrer</button>
        <a href="dashboard.php?page=articles" class="btn btn-secondary">Annuler</a>
    </form>
</div>
