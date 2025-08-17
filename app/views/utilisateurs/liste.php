<?php
require_once __DIR__ . '/../../controllers/UserController.php';
$controller = new UserController();

// ✅ TRAITEMENT AVANT AFFICHAGE
if (isset($_GET['delete'])) {
    $controller->deleteIfAgent($_GET['delete']);
    header("Location: dashboard.php?page=utilisateurs");
    exit();
}

$users = $controller->getAll();
?>

<div class="container mt-4">
    <h2>👥 Liste des Utilisateurs</h2>

    <div class="mb-3">
        <a href="dashboard.php?page=ajout_user" class="btn btn-success">
            ➕ Ajouter un utilisateur
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id_utilisateur'] ?></td>
                    <td><?= htmlspecialchars($u['nom']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= $u['role'] ?></td>
                    <td>
                        <a href="dashboard.php?page=modifier_user&id=<?= $u['id_utilisateur'] ?>" class="btn btn-sm btn-primary">✏️ Modifier</a>

                        <?php if ($role === 'Admin' && $u['role'] === 'Agent'): ?>
                <a href="dashboard.php?page=utilisateurs&delete=<?= $u['id_utilisateur'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')" class="btn btn-danger btn-sm">🗑️</a>
                <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
