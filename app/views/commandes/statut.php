<?php
require_once __DIR__ . '/../../controllers/CommandeController.php';
$controller = new CommandeController();

$id = $_GET['id'] ?? null;
if (!$id) die("ID manquant");

if (isset($_POST['valider'])) {
    $controller->changerStatut($id, $_POST['statut']);
    header("Location: dashboard.php?page=commandes");
}

$statut_actuel = $_GET['statut'];
?>

<div class="container mt-4">
    <h3>🔄 Modifier le Statut de la Commande #<?= $id ?></h3>

    <form method="POST">
        <div class="mb-3">
            <label>Nouveau Statut</label>
            <select name="statut" class="form-select">
                <option <?= $statut_actuel == 'En attente' ? 'selected' : '' ?>>En attente</option>
                <option <?= $statut_actuel == 'Validée' ? 'selected' : '' ?>>Validée</option>
                <option <?= $statut_actuel == 'Livrée' ? 'selected' : '' ?>>Livrée</option>
            </select>
        </div>
        <button name="valider" class="btn btn-primary">Modifier</button>
        <a href="dashboard.php?page=commandes" class="btn btn-secondary">Retour</a>
    </form>
</div>
