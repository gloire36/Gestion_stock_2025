<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';
$controller = new ArticleController();

$article = $controller->getOne($_GET['id']);
$stocks = $controller->getStocks();
$fournisseurs = $controller->getFournisseurs();
$categories = $controller->getCategories();

if (isset($_POST['update'])) {
    $controller->update(
        $_GET['id'],
        $_POST['nom'],
        $_POST['reference'],
        $_POST['quantite'],
        $_POST['date_expiration'],
        $_POST['etat'],
        $_POST['stock'],
        $_POST['fournisseur'],
        $_POST['categorie'] ?? null
    );
    echo "<script>
        alert('Article mis à jour avec succès !');
        window.location.href='dashboard.php?page=articles';
    </script>";
}
?>

<div class="container mt-4">
    <h3>✏️ Modifier l'Article</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Nom de l'article</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($article['nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Référence</label>
            <input type="text" name="reference" class="form-control" value="<?= htmlspecialchars($article['reference']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control" value="<?= $article['quantite'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Date d'expiration</label>
            <input type="date" name="date_expiration" class="form-control" value="<?= $article['date_expiration'] ?>">
        </div>

        <div class="mb-3">
            <label>État</label>
            <select name="etat" class="form-select" required>
                <option value="Neuf" <?= $article['etat'] === 'Neuf' ? 'selected' : '' ?>>Neuf</option>
                <option value="Défectueux" <?= $article['etat'] === 'Défectueux' ? 'selected' : '' ?>>Défectueux</option>
                <option value="Périmé" <?= $article['etat'] === 'Périmé' ? 'selected' : '' ?>>Périmé</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <select name="stock" class="form-select" required>
                <?php foreach ($stocks as $s): ?>
                    <option value="<?= $s['id_stock'] ?>" <?= $s['id_stock'] == $article['id_stock'] ? 'selected' : '' ?>>
                        <?= "Stock #" . $s['id_stock'] ?> (Min: <?= $s['seuil_min'] ?> - Max: <?= $s['seuil_max'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Fournisseur</label>
            <select name="fournisseur" class="form-select" required>
                <?php foreach ($fournisseurs as $f): ?>
                    <option value="<?= $f['id_fournisseur'] ?>" <?= $f['id_fournisseur'] == $article['id_fournisseur'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['nom']) ?> (<?= $f['contact'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">-- Aucune --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id_categorie'] ?>" <?= $c['id_categorie'] == $article['id_categorie'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-primary" name="update">Mettre à jour</button>
        <a href="dashboard.php?page=articles" class="btn btn-secondary">Annuler</a>
    </form>
</div>
