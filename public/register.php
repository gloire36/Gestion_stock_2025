<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header text-center">Créer un utilisateur</div>
                <div class="card-body">
                    <form method="POST">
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
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Rôle</label>
                            <select name="role" class="form-select" required>
                                <option value="Agent">Agent</option>
                                <option value="Gestionnaire">Gestionnaire</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button name="register" class="btn btn-success">S’inscrire</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../app/controllers/AuthController.php';
$controller = new AuthController();
if (isset($_POST['register'])) {
    if ($controller->register($_POST['nom'], $_POST['email'], $_POST['password'], $_POST['role'])) {
        echo "<script>Swal.fire('Succès', 'Utilisateur inscrit avec succès!', 'success');</script>";
    } else {
        echo "<script>Swal.fire('Erreur', 'Inscription échouée.', 'error');</script>";
    }
}
?>
</body>
</html>