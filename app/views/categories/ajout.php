<?php
require_once __DIR__ . '/../../controllers/CategorieController.php';
$controller = new CategorieController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create($_POST['nom'], $_POST['description']);
    echo "<script>
        alert('Catégorie ajoutée avec succès !');
        window.location.href = 'dashboard.php?page=categories';
    </script>";
    exit;
}
?>

<div class="container mt-4">
    <h3>➕ Nouvelle catégorie</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="dashboard.php?page=categories" class="btn btn-secondary">Annuler</a>
    </form>
</div>
