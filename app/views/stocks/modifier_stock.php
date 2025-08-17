<?php
require_once __DIR__ . '/../../controllers/StockController.php';
$controller = new StockController();

$id = $_GET['id'] ?? null;
if (!$id) die("Stock non trouvé.");

$stock = $controller->getById($id);

if (isset($_POST['update'])) {
    $controller->update($id, $_POST['min'], $_POST['max']);
    header("Location: dashboard.php?page=stocks");
}
?>

<div class="container mt-4">
    <h2>✏️ Modifier Stock</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Seuil minimum</label>
            <input type="number" name="min" value="<?= $stock['seuil_min'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Seuil maximum</label>
            <input type="number" name="max" value="<?= $stock['seuil_max'] ?>" class="form-control" required>
        </div>
        <button name="update" class="btn btn-primary">Mettre à jour</button>
        <a href="dashboard.php?page=stocks" class="btn btn-secondary">Annuler</a>
    </form>
</div>
