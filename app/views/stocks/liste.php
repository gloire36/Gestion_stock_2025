<?php
require_once __DIR__ . '/../../controllers/StockController.php';
$controller = new StockController();

if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: dashboard.php?page=stocks");
    exit();
}

$stocks = $controller->getAll();
?>

<div class="container mt-4">
    <h2>📦 Gestion des Stocks</h2>

    <div class="mb-3">
        <a href="dashboard.php?page=ajout_stock" class="btn btn-success">➕ Ajouter Stock</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Seuil Minimum</th>
                <th>Seuil Maximum</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stocks as $s): ?>
            <tr>
                <td><?= $s['id_stock'] ?></td>
                <td><?= $s['seuil_min'] ?></td>
                <td><?= $s['seuil_max'] ?></td>
                <td>
                    <a href="dashboard.php?page=modifier_stock&id=<?= $s['id_stock'] ?>" class="btn btn-sm btn-primary">✏️</a>
                    <a href="dashboard.php?page=stocks&delete=<?= $s['id_stock'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
