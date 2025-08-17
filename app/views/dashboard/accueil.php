<?php
require_once __DIR__ . '/../../models/Article.php';
require_once __DIR__ . '/../../models/Utilisateur.php';
require_once __DIR__ . '/../../models/Commande.php';
require_once __DIR__ . '/../../models/Fournisseur.php';
require_once __DIR__ . '/../../models/Notification.php';
require_once __DIR__ . '/../../models/Agent.php';

// 🔄 Synchroniser les alertes automatiquement
$notificationModel = new Notification();
$notificationModel->synchroniserAlertesSeuil();

$articleModel = new Article();
$userModel = new Utilisateur();
$commandeModel = new Commande();
$fournisseurModel = new Fournisseur();
$agentModel = new Agent();

$articles = $articleModel->getAll();
$nb_articles = count($articles);
$nb_neufs = count(array_filter($articles, fn($a) => $a['etat'] === 'Neuf'));
$nb_defectueux = count(array_filter($articles, fn($a) => $a['etat'] === 'Défectueux'));
$nb_perimes = count(array_filter($articles, fn($a) => $a['etat'] === 'Périmé'));
$nb_utilisateurs = count($userModel->getAll());
$nb_commandes = $commandeModel->countAll();
$nb_fournisseurs = count($fournisseurModel->getAll());
$nb_notifications = count($notificationModel->getAll());
$nb_agents = count($agentModel->getAll());
?>


<style>
    .card-stat {
        transition: transform 0.2s ease-in-out;
        border-left: 5px solid;
    }

    .card-stat:hover {
        transform: scale(1.03);
        cursor: pointer;
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.5rem;
        color: white;
    }

    .border-left-primary { border-left: 5px solid #0d6efd; }
    .border-left-success { border-left: 5px solid #198754; }
    .border-left-danger { border-left: 5px solid #dc3545; }
    .border-left-secondary { border-left: 5px solid #6c757d; }
    .border-left-dark { border-left: 5px solid #343a40; }
    .border-left-info { border-left: 5px solid #0dcaf0; }
    .border-left-warning { border-left: 5px solid #ffc107; }
</style>

<div class="container mt-4">
    <h2 class="mb-4">📊 Tableau de bord général</h2>

    <div class="row g-4">
        <!-- Total Articles -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-primary me-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h6>Total Articles</h6>
                        <h3><?= $nb_articles ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Neufs -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-success">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-success me-3">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <h6>Articles Neufs</h6>
                        <h3><?= $nb_neufs ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Défectueux -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-danger">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-danger me-3">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <h6>Défectueux</h6>
                        <h3><?= $nb_defectueux ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Périmés -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-secondary">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-secondary me-3">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div>
                        <h6>Périmés</h6>
                        <h3><?= $nb_perimes ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Utilisateurs -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-dark">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-dark me-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h6>Utilisateurs</h6>
                        <h3><?= $nb_utilisateurs ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Commandes -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-info">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-info me-3">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                    <div>
                        <h6>Commandes</h6>
                        <h3><?= $nb_commandes ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fournisseurs -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-warning">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-warning text-dark me-3">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div>
                        <h6>Fournisseurs</h6>
                        <h3><?= $nb_fournisseurs ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-danger">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-danger me-3">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div>
                        <h6>Notifications</h6>
                        <h3><?= $nb_notifications ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agents -->
        <div class="col-md-4">
            <div class="card shadow card-stat border-left-secondary">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-secondary me-3">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <h6>Agents Entrepôt</h6>
                        <h3><?= $nb_agents ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Graphique avec Chart.js -->
<div class="mt-5">
    <h4>📈 Répartition des Articles par État</h4>
    <canvas id="etatChart" height="120"></canvas>
</div>

<script>
const ctx = document.getElementById('etatChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Neufs', 'Défectueux', 'Périmés'],
        datasets: [{
            label: 'Nombre d’articles',
            data: [<?= $nb_neufs ?>, <?= $nb_defectueux ?>, <?= $nb_perimes ?>],
            backgroundColor: ['#198754', '#dc3545', '#6c757d'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'État des articles dans le stock'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
</script>
