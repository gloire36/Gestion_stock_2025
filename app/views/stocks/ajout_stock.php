<?php
require_once __DIR__ . '/../../controllers/StockController.php';
$controller = new StockController();

if (isset($_POST['create'])) {
    $controller->create($_POST['min'], $_POST['max']);
    header("Location: dashboard.php?page=stocks");
}
?>

<div class="container mt-4">
    <h2>➕ Ajouter un Stock</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Seuil minimum</label>
            <input type="number" name="min" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Seuil maximum</label>
            <input type="number" name="max" class="form-control" required>
        </div>
        <button name="create" class="btn btn-success">Enregistrer</button>
        <a href="dashboard.php?page=stocks" class="btn btn-secondary">Annuler</a>
    </form>
</div>
