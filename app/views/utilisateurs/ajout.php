<div class="container mt-4">
    <h3>➕ Ajouter un utilisateur</h3>
    <form method="POST" action="dashboard.php?page=ajout_user">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="text" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Rôle</label>
            <select name="role" class="form-select" required>
                <option value="Agent">Agent</option>
                <option value="Gestionnaire">Gestionnaire</option>
                <option value="Admin">Admin</option>
            </select>
        </div>
        <button class="btn btn-success" name="create">Enregistrer</button>
        <a href="dashboard.php?page=utilisateurs" class="btn btn-secondary">Retour</a>
    </form>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
require_once __DIR__ . '/../../controllers/UserController.php';
$controller = new UserController();

// Traitement du formulaire
if (isset($_POST['create'])) {
    $ok = $controller->create($_POST['nom'], $_POST['email'], $_POST['password'], $_POST['role']);

    if ($ok) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: 'Utilisateur ajouté avec succès!',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'dashboard.php?page=utilisateurs';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire('Erreur', 'Échec de l\'ajout.', 'error');
        </script>";
    }
}
?>
