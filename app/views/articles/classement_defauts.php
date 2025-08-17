<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';
$controller = new ArticleController();
$controller->detecterDefautsEtPerimes();

echo "<div class='alert alert-success m-4'>Défauts et produits périmés classés avec succès.</div>";
echo "<a href='dashboard.php?page=articles' class='btn btn-primary m-4'>Retour</a>";
