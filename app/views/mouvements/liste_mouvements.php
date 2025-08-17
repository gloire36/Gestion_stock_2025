<?php
require_once __DIR__ . '/../../controllers/MouvementController.php';
require_once __DIR__ . '/../../models/Article.php';

$controller = new MouvementController();
$articleModel = new Article();

// Filtres
$type_filtre = $_POST['type_mouvement'] ?? 'Tous';
$date_debut = $_POST['date_debut'] ?? '';
$date_fin = $_POST['date_fin'] ?? '';
$article_id = $_POST['article_id'] ?? '';

// Tous les mouvements
$mouvements = $controller->getAll();

// Filtres
if ($type_filtre !== 'Tous') {
    $mouvements = array_filter($mouvements, fn($m) => $m['type_mouvement'] === $type_filtre);
}
if ($date_debut && $date_fin) {
    $mouvements = array_filter($mouvements, function ($m) use ($date_debut, $date_fin) {
        return $m['date_mouvement'] >= $date_debut . ' 00:00:00' && $m['date_mouvement'] <= $date_fin . ' 23:59:59';
    });
}
$dernierMouvement = null;
$lastQteStock = null;

if ($article_id) {
    $mouvements = array_filter($mouvements, fn($m) => $m['id_article'] == $article_id);
    // Récupérer le dernier mouvement par date
    foreach ($controller->getAll() as $m) {
        if ($m['id_article'] == $article_id) {
            if (!$dernierMouvement || $m['date_mouvement'] > $dernierMouvement['date_mouvement']) {
                $dernierMouvement = $m;
            }
        }
    }
    $lastQteStock = $articleModel->getById($article_id)['quantite'] ?? null;
}

// Reconstituer les quantités avant/après
$stock_par_article = [];
foreach ($articleModel->getAll() as $article) {
    $stock_par_article[$article['id_article']] = $article['quantite'];
}

$mouvements_affiches = [];
foreach (array_reverse($mouvements) as $m) {
    $id = $m['id_article'];
    $qte_mvt = $m['quantite'];
    $type = $m['type_mouvement'];

    $stock_apres = $stock_par_article[$id];
    $stock_avant = ($type === 'Entrée') ? $stock_apres - $qte_mvt : $stock_apres + $qte_mvt;

    $mouvements_affiches[] = [
        'nom_article' => $m['nom_article'],
        'type' => $type,
        'quantite' => $qte_mvt,
        'stock_apres' => $stock_apres,
        'stock_avant' => $stock_avant,
        'nom_agent' => $m['nom_agent'],
        'date_mouvement' => $m['date_mouvement']
    ];

    $stock_par_article[$id] = $stock_avant;
}
$mouvements_affiches = array_reverse($mouvements_affiches);
?>

<div class="container mt-4">
    <h3>📦 Liste des Mouvements de Stock</h3>

    <?php if ($article_id && $lastQteStock && $dernierMouvement): ?>
        <div class="alert alert-info">
            ✅ Dernier mouvement pour <strong><?= htmlspecialchars($dernierMouvement['nom_article']) ?></strong> :
            <br>
            🔄 <strong><?= $dernierMouvement['type_mouvement'] ?></strong> de <strong><?= $dernierMouvement['quantite'] ?></strong> unité(s)
            effectué le <strong><?= date('d/m/Y à H:i', strtotime($dernierMouvement['date_mouvement'])) ?></strong>.
            <br>📦 Quantité actuelle en stock : <strong><?= $lastQteStock ?></strong>
        </div>
    <?php endif; ?>

    <!-- 🔍 Filtres -->
    <form method="POST" class="row g-3 mb-3">
        <div class="col-md-2">
            <label class="form-label">Type</label>
            <select name="type_mouvement" class="form-select">
                <option value="Tous" <?= $type_filtre === 'Tous' ? 'selected' : '' ?>>Tous</option>
                <option value="Entrée" <?= $type_filtre === 'Entrée' ? 'selected' : '' ?>>Entrée</option>
                <option value="Sortie" <?= $type_filtre === 'Sortie' ? 'selected' : '' ?>>Sortie</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Date début</label>
            <input type="date" name="date_debut" value="<?= $date_debut ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Date fin</label>
            <input type="date" name="date_fin" value="<?= $date_fin ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Article</label>
            <select name="article_id" class="form-select">
                <option value="">-- Tous les articles --</option>
                <?php foreach ($articleModel->getAll() as $a): ?>
                    <option value="<?= $a['id_article'] ?>" <?= $article_id == $a['id_article'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto align-self-end">
            <button class="btn btn-primary">Filtrer</button>
            <a href="dashboard.php?page=mouvements" class="btn btn-secondary">Réinitialiser</a>
        </div>
        <div class="col-auto align-self-end">
            <a href="export_mouvements.php?type=<?= $type_filtre ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>
    </form>

    <a href="dashboard.php?page=ajout_mouvement" class="btn btn-success mb-3">➕ Ajouter un mouvement</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>Article</th>
            <th>Type</th>
            <th>Quantité</th>
            <th>Qte Avant</th>
            <th>Qte Après</th>
            <th>Agent</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($mouvements_affiches as $m): ?>
            <?php
            $badgeClass = ($m['type'] === 'Entrée') ? 'badge bg-success' : 'badge bg-danger';
            $style = ($m['stock_apres'] < 0) ? 'text-danger fw-bold' : '';
            ?>
            <tr>
                <td><?= htmlspecialchars($m['nom_article']) ?></td>
                <td><span class="<?= $badgeClass ?>"><?= $m['type'] ?></span></td>
                <td><?= $m['quantite'] ?></td>
                <td><?= $m['stock_avant'] ?></td>
                <td class="<?= $style ?>"><?= $m['stock_apres'] ?></td>
                <td><?= htmlspecialchars($m['nom_agent']) ?></td>
                <td><?= $m['date_mouvement'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- 📊 Graphique -->
    <?php
    $stats_journalieres = [];
    foreach ($mouvements as $m) {
        $jour = substr($m['date_mouvement'], 0, 10);
        $type = $m['type_mouvement'];
        if (!isset($stats_journalieres[$jour])) {
            $stats_journalieres[$jour] = ['Entrée' => 0, 'Sortie' => 0];
        }
        $stats_journalieres[$jour][$type] += $m['quantite'];
    }
    $labels = json_encode(array_keys($stats_journalieres));
    $data_entree = json_encode(array_column($stats_journalieres, 'Entrée'));
    $data_sortie = json_encode(array_column($stats_journalieres, 'Sortie'));
    ?>

    <div class="mt-5">
        <h4>📊 Mouvements par jour</h4>
        <canvas id="chartMouvements"></canvas>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartMouvements').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= $labels ?>,
                datasets: [
                    {
                        label: 'Entrées',
                        data: <?= $data_entree ?>,
                        backgroundColor: '#198754'
                    },
                    {
                        label: 'Sorties',
                        data: <?= $data_sortie ?>,
                        backgroundColor: '#dc3545'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Quantité des mouvements par jour'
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
</div>
