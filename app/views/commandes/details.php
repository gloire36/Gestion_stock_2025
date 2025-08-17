<?php
require_once __DIR__ . '/../../controllers/CommandeController.php';
$controller = new CommandeController();

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>Commande introuvable.</div>";
    return;
}

$id_commande = $_GET['id'];
$commande = $controller->getOne($id_commande);
$articles = $controller->getArticles($id_commande);

if (!$commande) {
    echo "<div class='alert alert-warning'>Commande non trouvée.</div>";
    return;
}
?>

<div class="container mt-4">
    <h3>📦 Détails de la commande #<?= $commande['id_commande'] ?></h3>

    <div class="mb-3">
        <strong>Fournisseur :</strong> <?= htmlspecialchars($commande['nom_fournisseur']) ?><br>
        <strong>Date :</strong> <?= $commande['date_commande'] ?><br>
        <strong>Statut :</strong> <?= $commande['statut'] ?>
    </div>

    <h5>📝 Articles commandés :</h5>
    <table class="table table-bordered">
        <thead class="table-secondary">
            <tr>
                <th>Nom de l'article</th>
                <th>Référence</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['nom']) ?></td>
                        <td><?= htmlspecialchars($a['reference']) ?></td>
                        <td><?= $a['quantite'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">Aucun article trouvé dans cette commande.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="dashboard.php?page=commandes" class="btn btn-secondary">← Retour</a>
</div>
