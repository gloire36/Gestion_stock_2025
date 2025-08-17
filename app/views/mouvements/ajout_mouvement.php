<?php
require_once __DIR__ . '/../../controllers/MouvementController.php';
require_once __DIR__ . '/../../models/Article.php';
require_once __DIR__ . '/../../models/Agent.php';

$controller = new MouvementController();
$articleModel = new Article();
$agentModel = new Agent();

$articles = $articleModel->getAll();
$agents = $agentModel->getAll();

// ✅ Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $controller->create($_POST['article'], $_POST['type'], $_POST['quantite'], $_POST['agent']);
    if ($success) {
        echo "<script>
            window.location.href='dashboard.php?page=mouvements';
        </script>";
        exit();
    }
}
?>

<div class="container mt-4">
    <h3>➕ Enregistrer un Mouvement</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Article</label>
            <select name="article" class="form-select" required>
                <option value="">-- Choisir un article --</option>
                <?php foreach ($articles as $a): ?>
                    <option value="<?= $a['id_article'] ?>"><?= htmlspecialchars($a['nom']) ?> (Stock: <?= $a['quantite'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Type de mouvement</label>
            <select name="type" class="form-select" required>
                <option value="Entrée">Entrée</option>
                <option value="Sortie">Sortie</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control" required min="1">
        </div>

        <div class="mb-3">
            <label>Agent</label>
            <select name="agent" class="form-select" required>
                <option value="">-- Choisir un agent --</option>
                <?php foreach ($agents as $ag): ?>
                    <option value="<?= $ag['id_agent'] ?>"><?= htmlspecialchars($ag['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-success">Enregistrer</button>
        <a href="dashboard.php?page=mouvements" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<!-- ✅ SweetAlert pour erreur -->
<?php if (isset($_SESSION['mouvement_error'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Erreur de mouvement',
            html: '<?= addslashes($_SESSION['mouvement_error']) ?>',
            confirmButtonColor: '#d33'
        });
    </script>
    <?php unset($_SESSION['mouvement_error']); ?>
<?php endif; ?>
