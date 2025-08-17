<?php
session_start();
require_once __DIR__ . 
'/../app/controllers/AuthController.php';
require_once __DIR__ . 
'/../app/services/AuthService.php';

$controller = new AuthController();

// Traitement de la connexion
if (isset($_POST['login'])) {
    $user = $controller->login($_POST['email'], $_POST['password']);
    if ($user) {
        // Redirection basée sur le rôle après connexion réussie
        header('Location: dashboard.php');
        exit();
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire('Erreur', 'Identifiants incorrects', 'error');
            });
        </script>";
    }
}

// Gérer la redirection vers la page non autorisée
if (isset($_GET['route']) && $_GET['route'] === 'unauthorized') {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire('Accès non autorisé', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.', 'warning');
        });
    </script>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h4>🔐 Connexion</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="d-grid">
                                <button name="login" class="btn btn-primary">Se connecter</button>
                            </div>
                        </form>
                        <div class="mt-3 text-center text-muted">
                            <small>© 2025 - Gestion Stock</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (facultatif mais conseillé) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


