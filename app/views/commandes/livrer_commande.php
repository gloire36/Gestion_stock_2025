<?php
require_once __DIR__ . '/../../controllers/CommandeController.php';
require_once __DIR__ . '/../../controllers/ArticleController.php';

$commandeCtrl = new CommandeController();
$articleCtrl = new ArticleController();

$id_commande = $_GET['id'] ?? null;

if ($id_commande) {
    $articles = $commandeCtrl->getArticles($id_commande);

    foreach ($articles as $a) {
        // 🔄 Ajouter la quantité commandée à l’article
        $articleCtrl->ajouterQuantite($a['id_article'], $a['quantite']);
    }

    // ✅ Marquer comme livrée
    $commandeCtrl->changerStatut($id_commande, 'Livrée');

    // 🔁 Redirection
    header("Location: dashboard.php?page=commandes");
    exit();
}
?>
