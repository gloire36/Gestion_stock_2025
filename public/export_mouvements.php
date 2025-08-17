<?php
// 🔗 Connexion à la base et modèles nécessaires
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/models/Mouvement.php';
require_once __DIR__ . '/../app/models/Article.php';

// 🔄 Initialisation des modèles
$mouvementModel = new Mouvement();
$articleModel = new Article();

// ✅ Récupération des filtres (depuis l’URL)
$type_filtre = $_GET['type'] ?? 'Tous';
$date_debut = $_GET['date_debut'] ?? '';
$date_fin = $_GET['date_fin'] ?? '';

// 📦 Tous les mouvements
$allMouvements = $mouvementModel->getAll();

// 🔍 Filtrage par type
if ($type_filtre !== 'Tous') {
    $allMouvements = array_filter($allMouvements, fn($m) => $m['type_mouvement'] === $type_filtre);
}

// 🔍 Filtrage par date
if ($date_debut && $date_fin) {
    $allMouvements = array_filter($allMouvements, function ($m) use ($date_debut, $date_fin) {
        return $m['date_mouvement'] >= $date_debut . ' 00:00:00' && $m['date_mouvement'] <= $date_fin . ' 23:59:59';
    });
}

// 🧮 Stock par article (quantité actuelle)
$stock_par_article = [];
foreach ($articleModel->getAll() as $a) {
    $stock_par_article[$a['id_article']] = $a['quantite'];
}

// 🔄 Reconstruction des mouvements (calcul des quantités avant/après)
$mouvements_affiches = [];
foreach (array_reverse($allMouvements) as $m) {
    $id = $m['id_article'];
    $qte = $m['quantite'];
    $type = $m['type_mouvement'];

    $stock_apres = $stock_par_article[$id];
    $stock_avant = ($type === 'Entrée') ? $stock_apres - $qte : $stock_apres + $qte;

    $mouvements_affiches[] = [
        'nom_article' => $m['nom_article'],
        'type' => $type,
        'quantite' => $qte,
        'stock_avant' => $stock_avant,
        'stock_apres' => $stock_apres,
        'nom_agent' => $m['nom_agent'],
        'date_mouvement' => $m['date_mouvement']
    ];

    // Mise à jour du stock courant pour l’article
    $stock_par_article[$id] = $stock_avant;
}

// 🧾 Générer un fichier Excel simple (CSV)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="mouvements_export.csv"');

// 🔄 Ouverture du flux de sortie
$output = fopen('php://output', 'w');

// 🏷️ En-tête CSV
fputcsv($output, ['Article', 'Type', 'Quantité', 'Qte Avant', 'Qte Après', 'Agent', 'Date']);

// 📝 Données ligne par ligne
foreach (array_reverse($mouvements_affiches) as $m) {
    fputcsv($output, [
        $m['nom_article'],
        $m['type'],
        $m['quantite'],
        $m['stock_avant'],
        $m['stock_apres'],
        $m['nom_agent'],
        $m['date_mouvement']
    ]);
}

fclose($output);
exit;
?>
