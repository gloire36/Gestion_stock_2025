<?php
require_once __DIR__ . '/../../controllers/CategorieController.php';
$controller = new CategorieController();

// On récupère la catégorie à modifier
$categorie = $controller->getOne($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($_GET['id'], $_POST['nom'], $_POST['description']);
    echo "<script>
        alert('Catégorie mise à jour avec succès !');
        window.location.href = 'dashboard.php?page=categories';
    </script>";
    exit;
}
?>

<div class="container mt-4">
    <h3>✏️ Modifier la Catégorie</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($categorie['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($categorie['description']) ?></textarea>
        </div>
        <button class="btn btn-primary">Mettre à jour</button>
        <a href="dashboard.php?page=categories" class="btn btn-secondary">Annuler</a>
    </form>
</div>
