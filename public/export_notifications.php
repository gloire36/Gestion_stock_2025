<?php
// 🔗 Connexion et configuration
require_once __DIR__ . '/../app/config/config.php';

// ✅ Connexion PDO via $pdo global
global $pdo;

// 🔄 Requête SQL pour charger les notifications avec article et fournisseur
$sql = "SELECT N.*, A.nom AS nom_article, F.nom AS nom_fournisseur
        FROM Notification N
        LEFT JOIN Article A ON N.id_article = A.id_article
        LEFT JOIN Fournisseur F ON N.id_fournisseur = F.id_fournisseur
        ORDER BY N.date_envoi DESC";

$notifications = $pdo->query($sql)->fetchAll();

// 📄 En-têtes HTTP pour export CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="notifications_export.csv"');

// 📤 Ouverture du flux
$output = fopen('php://output', 'w');

// 🧾 En-tête du tableau
fputcsv($output, ['Message', 'Cause', 'Fournisseur', 'Article', 'Date']);

// 📝 Données ligne par ligne
foreach ($notifications as $n) {
    fputcsv($output, [
        $n['message'],
        $n['cause'],
        $n['nom_fournisseur'] ?? 'N/A',
        $n['nom_article'] ?? 'N/A',
        $n['date_envoi']
    ]);
}

fclose($output);
exit;
?>
