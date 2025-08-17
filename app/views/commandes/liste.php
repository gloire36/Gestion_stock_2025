<?php
require_once __DIR__ . '/../../controllers/CommandeController.php';
$controller = new CommandeController();
$commandes = $controller->getAll();
?>

<div class="container mt-4">
    <h2>📋 Liste des Commandes</h2>
    <a href="dashboard.php?page=ajout_commande" class="btn btn-primary mb-3">➕ Nouvelle commande</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Fournisseur</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $c): ?>
            <tr>
                <td><?= $c['date_commande'] ?></td>
                <td><?= $c['fournisseur'] ?></td>
                <td><?= $c['statut'] ?></td>
                <td>
                    <a href="dashboard.php?page=details_commande&id=<?= $c['id_commande'] ?>" class="btn btn-sm btn-primary">📦 Détails</a>
                    <a href="dashboard.php?page=commandes&delete=<?= $c['id_commande'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-sm btn-danger">🗑️</a>
                    <a href="dashboard.php?page=livrer_commande&id=<?= $c['id_commande'] ?>" class="btn btn-sm btn-success">✅ Livrer</a>

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: dashboard.php?page=commandes");
}
?>
