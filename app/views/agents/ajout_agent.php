<?php
require_once __DIR__ . '/../../controllers/AgentController.php';
$controller = new AgentController();

if (isset($_POST['create'])) {
    $controller->create($_POST['nom'], $_POST['identifiant']);
    header("Location: dashboard.php?page=agents");
}
?>

<div class="container mt-4">
    <h2>➕ Ajouter un Agent</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Identifiant</label>
            <input type="text" name="identifiant" class="form-control" required>
        </div>
        <button name="create" class="btn btn-success">Créer</button>
        <a href="dashboard.php?page=agents" class="btn btn-secondary">Annuler</a>
    </form>
</div>
