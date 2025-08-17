<?php
require_once __DIR__ . '/../../controllers/AgentController.php';
$controller = new AgentController();

if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: dashboard.php?page=agents");
    exit();
}

$agents = $controller->getAll();
?>

<div class="container mt-4">
    <h2>👤 Agents Entrepôt</h2>
    <a href="dashboard.php?page=ajout_agent" class="btn btn-success mb-3">➕ Ajouter Agent</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Identifiant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($agents as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['nom']) ?></td>
                <td><?= $a['identifiant'] ?></td>
                <td>
                    <a href="dashboard.php?page=modifier_agent&id=<?= $a['id_agent'] ?>" class="btn btn-primary btn-sm">✏️</a>
                    <a href="dashboard.php?page=agents&delete=<?= $a['id_agent'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
