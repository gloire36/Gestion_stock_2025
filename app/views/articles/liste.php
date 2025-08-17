<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';

$controller = new ArticleController();

// ✅ Suppression
if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: dashboard.php?page=articles");
    exit();
}

// ✅ Recherche
$articles = [];
if (isset($_POST['filtrer'])) {
    $mot = $_POST['mot_cle'] ?? '';
    $articles = $controller->search($mot);
} else {
    $articles = $controller->getAll();
}
?>

<div class="container mt-4">
    <h2>📦 Liste des Articles</h2>

    <!-- 🔍 Recherche -->
    <form method="POST" class="row g-3 mb-3">
        <div class="col-md-6">
            <input type="text" name="mot_cle" class="form-control"
                   placeholder="🔍 Rechercher par nom, référence, fournisseur, état ou catégorie"
                   value="<?= $_POST['mot_cle'] ?? '' ?>">
        </div>
        <div class="col-auto">
            <button type="submit" name="filtrer" class="btn btn-primary">Rechercher</button>
            <a href="dashboard.php?page=articles" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <!-- ➕ Boutons -->
    <div class="mb-3">
        <a href="dashboard.php?page=ajout_article" class="btn btn-success">➕ Ajouter un article</a>
        <a href="export_articles.php?type=pdf" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="export_articles.php?type=excel" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</a>
    </div>

    <!-- 🧾 Tableau -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Référence</th>
                <th>Quantité (Stock initial)</th>
                <th>État</th>
                <th>Date Expiration</th>
                <th>Catégorie</th>
                <th>Fournisseur</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $a): ?>
                <tr>
                    <td><?= $a['id_article'] ?></td>
                    <td><?= htmlspecialchars($a['nom']) ?></td>
                    <td><?= htmlspecialchars($a['reference']) ?></td>
                    <td><?= $a['quantite'] ?></td>
                    <td><?= $a['etat'] ?></td>
                    <td><?= $a['date_expiration'] ?></td>
                    <td><?= $a['nom_categorie'] ?? '-' ?></td>
                    <td><?= $a['nom_fournisseur'] ?? '-' ?></td>
                    <td>
                        <a href="dashboard.php?page=modifier_article&id=<?= $a['id_article'] ?>" class="btn btn-sm btn-primary">✏️</a>
                        <a href="dashboard.php?page=articles&delete=<?= $a['id_article'] ?>" onclick="return confirm('Supprimer cet article ?')" class="btn btn-sm btn-danger">🗑️</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center">Aucun article trouvé.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
