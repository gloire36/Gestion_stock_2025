<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';
$controller = new ArticleController();
$controller->genererNotifications();

echo "<div class='alert alert-success m-4'>✅ Notifications générées avec succès.</div>";
echo "<a href='dashboard.php?page=notifications' class='btn btn-primary m-4'>Voir les alertes</a>";
