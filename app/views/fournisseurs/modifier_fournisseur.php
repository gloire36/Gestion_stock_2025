<?php
require_once __DIR__ . 
'/../../controllers/FournisseurController.php';
$controller = new FournisseurController();

$id = $_GET['id'] ?? null;
if (!$id) die("ID manquant");

$f = $controller->getById($id);
if (!$f) die("Fournisseur introuvable.");

if (isset($_POST['update'])) {
    $controller->update($id, $_POST['nom'], $_POST['contact'], $_POST['email'], $_POST['delai']);
    header("Location: dashboard.php?page=fournisseurs");
}
?>

<div class="container mt-4">
    <h2>✏️ Modifier Fournisseur</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($f['nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($f['contact']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($f['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Délai de livraison</label>
            <input type="number" name="delai" class="form-control" value="<?= $f['delai_livraison'] ?>" required>
        </div>

        <button class="btn btn-primary" name="update">Modifier</button>
        <a href="dashboard.php?page=fournisseurs" class="btn btn-secondary">Annuler</a>
    </form>
</div>
