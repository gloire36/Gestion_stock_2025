<?php
ob_start(); // Active le tampon de sortie
session_start();

require_once __DIR__ . 
'/../app/services/AuthService.php';
require_once __DIR__ . '/../app/controllers/NotificationController.php'; // Import du contrôleur de notification

// Rediriger si l\'utilisateur n\'est pas connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userRole = $_SESSION['user_role'];
$userName = $_SESSION['user_name'];
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        .sidebar { height: 100vh; }
        .nav-link.active { font-weight: bold; color: #0d6efd; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">GESTION STOCK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<!-- Structure principale -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-2 col-lg-2 d-md-block bg-light sidebar collapse show">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column p-2">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=accueil"><i class="bi bi-house"></i> Accueil</a></li>
                    <?php if (AuthService::isAdmin()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=utilisateurs"><i class="bi bi-people"></i> Utilisateurs</a></li>
                    <?php endif; ?>
                    <?php if (AuthService::isAdmin() || AuthService::isGestionnaire() || AuthService::isAgent()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=articles"><i class="bi bi-box"></i> Articles</a></li>
                    <?php endif; ?>
                    <?php if (AuthService::isAdmin() || AuthService::isGestionnaire()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=categories"><i class="bi bi-tags"></i> Catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=commandes"><i class="bi bi-receipt"></i> Commandes</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=fournisseurs"><i class="bi bi-truck"></i> Fournisseurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=stocks"><i class="bi bi-box-seam"></i> Stocks</a></li>
                    <?php endif; ?>
                    <?php if (AuthService::isAdmin() || AuthService::isAgent()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=agents"><i class="bi bi-person-badge"></i> Agents</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=mouvements"><i class="bi bi-arrow-left-right"></i> Mouvements</a></li>
                    <?php endif; ?>
                    <?php if (AuthService::isAdmin() || AuthService::isGestionnaire()): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=generer_alertes"><i class="bi bi-bell"></i> Générer Alertes</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=notifications"><i class="bi bi-bell-fill"></i> Notifications</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php?page=stats_chart"><i class="bi bi-bar-chart-line"></i> Statistiques</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                </ul>
            </div>
        </nav>

        <!-- Contenu principal -->
        <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
            <?php
            switch ($page) {
                case 'utilisateurs':
                    AuthService::checkRole('Admin');
                    include '../app/views/utilisateurs/liste.php';
                    break;
                case 'ajout_user':
                    AuthService::checkRole('Admin');
                    include '../app/views/utilisateurs/ajout.php';
                    break;
                case 'modifier_user':
                    AuthService::checkRole('Admin');
                    include '../app/views/utilisateurs/modifier.php';
                    break;
                case 'articles':
                    AuthService::checkRole('Agent');
                    include '../app/views/articles/liste.php';
                    break;
                case 'ajout_article':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/articles/ajout.php';
                    break;
                case 'modifier_article':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/articles/modifier.php';
                    break;
                case 'generer_alertes':
                    AuthService::checkRole('Gestionnaire');
                    $notifCtrl = new NotificationController();
                    $notifCtrl->synchroniserNotifications();
                    header("Location: dashboard.php?page=notifications");
                    exit();
                case 'notifications':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/notifications/liste.php';
                    break;
                case 'mouvements':
                    AuthService::checkRole('Agent');
                    include '../app/views/mouvements/liste_mouvements.php';
                    break;
                case 'ajout_mouvement':
                    AuthService::checkRole('Agent');
                    include '../app/views/mouvements/ajout_mouvement.php';
                    break;
                case 'detecter_defauts':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/articles/classement_defauts.php';
                    break;
                case 'stats_chart':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/articles/statistiques_charts.php';
                    break;
                case 'commandes':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/commandes/liste.php';
                    break;
                case 'ajout_commande':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/commandes/ajout_commande.php';
                    break;
                case 'changer_statut':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/commandes/statut.php';
                    break;
                case 'details_commande':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/commandes/details.php';
                    break;
                case 'livrer_commande':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/commandes/livrer_commande.php';
                    break;
                case 'fournisseurs':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/fournisseurs/liste.php';
                    break;
                case 'ajout_fournisseur':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/fournisseurs/ajout_fournisseur.php';
                    break;
                case 'modifier_fournisseur':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/fournisseurs/modifier_fournisseur.php';
                    break;
                case 'stocks':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/stocks/liste.php';
                    break;
                case 'ajout_stock':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/stocks/ajout_stock.php';
                    break;
                case 'modifier_stock':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/stocks/modifier_stock.php';
                    break;
                case 'agents':
                    AuthService::checkRole('Agent');
                    include '../app/views/agents/liste.php';
                    break;
                case 'ajout_agent':
                    AuthService::checkRole('Admin'); // Seul l'admin peut ajouter des agents
                    include '../app/views/agents/ajout_agent.php';
                    break;
                case 'modifier_agent':
                    AuthService::checkRole('Admin'); // Seul l'admin peut modifier des agents
                    include '../app/views/agents/modifier_agent.php';
                    break;
                case 'categories':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/categories/liste.php';
                    break;
                case 'ajout_categorie':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/categories/ajout.php';
                    break;
                case 'modifier_categorie':
                    AuthService::checkRole('Gestionnaire');
                    include '../app/views/categories/modifier.php';
                    break;
                default:
                    include '../app/views/dashboard/accueil.php';
                    break;
            }
            ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>


