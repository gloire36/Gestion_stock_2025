<?php
require_once __DIR__ . 
'/../../controllers/FournisseurController.php';
$controller = new FournisseurController();

if (isset($_POST['create'])) {
    $controller->create($_POST['nom'], $_POST['contact'], $_POST['email'], $_POST['delai']);
    header("Location: dashboard.php?page=fournisseurs");
}
?>

<div class="container mt-4">
    <h2>➕ Ajouter un Fournisseur</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Délai de livraison (en jours)</label>
            <input type="number" name="delai" class="form-control" required>
        </div>

        <button class="btn btn-success" name="create">Enregistrer</button>
        <a href="dashboard.php?page=fournisseurs" class="btn btn-secondary">Annuler</a>
    </form>
</div>
