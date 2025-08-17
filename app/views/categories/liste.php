<?php
require_once __DIR__ . '/../../controllers/CategorieController.php';
$controller = new CategorieController();

if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    echo "<script>
        alert('Catégorie supprimée avec succès.');
        window.location.href = 'dashboard.php?page=categories';
    </script>";
    exit();
}


$categories = $controller->getAll();
?>

<div class="container mt-4">
    <h3>📂 Liste des catégories</h3>
    <a href="dashboard.php?page=ajout_categorie" class="btn btn-success mb-3">➕ Ajouter une catégorie</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= htmlspecialchars($cat['nom']) ?></td>
                <td><?= htmlspecialchars($cat['description']) ?></td>
                <td>
                    <a href="dashboard.php?page=modifier_categorie&id=<?= $cat['id_categorie'] ?>" class="btn btn-sm btn-primary">✏️</a>
                    <a href="dashboard.php?page=categories&delete=<?= $cat['id_categorie'] ?>" onclick="return confirm('Supprimer cette catégorie ?')" class="btn btn-sm btn-danger">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
