<?php
require_once __DIR__ . '/../../controllers/AgentController.php';
$controller = new AgentController();

$id = $_GET['id'] ?? null;
if (!$id) die("Agent non trouvé");

$agent = $controller->getById($id);

if (isset($_POST['update'])) {
    $controller->update($id, $_POST['nom'], $_POST['identifiant']);
    header("Location: dashboard.php?page=agents");
}
?>

<div class="container mt-4">
    <h2>✏️ Modifier Agent</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= $agent['nom'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Identifiant</label>
            <input type="text" name="identifiant" class="form-control" value="<?= $agent['identifiant'] ?>" required>
        </div>
        <button name="update" class="btn btn-primary">Mettre à jour</button>
        <a href="dashboard.php?page=agents" class="btn btn-secondary">Annuler</a>
    </form>
</div>
