<?php
require_once __DIR__ . '/../../controllers/UserController.php';
$controller = new UserController();

// Récupération des données de l'utilisateur
$user = $controller->getOne($_GET['id']);
?>

<div class="container mt-4">
    <h3>✏️ Modifier l'utilisateur</h3>
    <form method="POST" action="dashboard.php?page=modifier_user&id=<?= $user['id_utilisateur'] ?>">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Rôle</label>
            <select name="role" class="form-select" required>
                <option value="Agent" <?= $user['role'] === 'Agent' ? 'selected' : '' ?>>Agent</option>
                <option value="Gestionnaire" <?= $user['role'] === 'Gestionnaire' ? 'selected' : '' ?>>Gestionnaire</option>
                <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <button class="btn btn-primary" name="update">Mettre à jour</button>
        <a href="dashboard.php?page=utilisateurs" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<!-- Traitement de la mise à jour -->
<?php
if (isset($_POST['update'])) {
    $controller->update($_GET['id'], $_POST['nom'], $_POST['email'], $_POST['role']);
    echo "<script>
        alert('Utilisateur modifié avec succès');
        window.location.href = 'dashboard.php?page=utilisateurs';
    </script>";
}
?>
