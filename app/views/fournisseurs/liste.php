<?php
require_once __DIR__ . 
'/../../controllers/FournisseurController.php';
$controller = new FournisseurController();

// Suppression si demandé
if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: dashboard.php?page=fournisseurs");
    exit();
}

$fournisseurs = $controller->getAll();
?>

<div class="container mt-4">
    <h2>🏢 Fournisseurs</h2>

    <!-- Boutons -->
    <div class="mb-3">
        <a href="dashboard.php?page=ajout_fournisseur" class="btn btn-success">➕ Ajouter un fournisseur</a>
    </div>

    <!-- Tableau -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Délai (jours)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($fournisseurs) > 0): ?>
                <?php foreach ($fournisseurs as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['nom']) ?></td>
                        <td><?= htmlspecialchars($f['contact']) ?></td>
                        <td><?= htmlspecialchars($f['email']) ?></td>
                        <td><?= $f['delai_livraison'] ?></td>
                        <td>
                            <a href="dashboard.php?page=modifier_fournisseur&id=<?= $f['id_fournisseur'] ?>" class="btn btn-primary btn-sm">✏️</a>
                            <a href="dashboard.php?page=fournisseurs&delete=<?= $f['id_fournisseur'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce fournisseur ?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Aucun fournisseur enregistré.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
