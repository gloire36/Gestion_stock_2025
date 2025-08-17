<?php
require_once __DIR__ . '/../../controllers/ArticleController.php';
$controller = new ArticleController();
$articles = $controller->getAll();

$total = count($articles);
$neufs = $defectueux = $perimes = 0;
$today = date('Y-m-d');

foreach ($articles as $a) {
    if ($a['etat'] === 'Neuf') $neufs++;
    if ($a['etat'] === 'Défectueux') $defectueux++;
    if ($a['etat'] === 'Périmé' || $a['date_expiration'] < $today) $perimes++;
}
?>

<div class="container mt-4">
    <h2>📊 Statistiques des Articles</h2>
    <canvas id="chartStat"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartStat');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Neuf', 'Défectueux', 'Périmé'],
            datasets: [{
                label: 'Nombre d\'articles',
                data: [<?= $neufs ?>, <?= $defectueux ?>, <?= $perimes ?>],
                backgroundColor: ['#198754', '#ffc107', '#dc3545']
            }]
        }
    });
</script>
