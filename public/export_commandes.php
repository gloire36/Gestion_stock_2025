<?php
require_once '../config/config.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=commandes_export.xls");

$stmt = $pdo->query("
    SELECT C.id_commande, C.date_commande, C.statut, F.nom AS fournisseur
    FROM Commande C
    JOIN Fournisseur F ON C.id_fournisseur = F.id_fournisseur
");

echo "N° Commande\tDate\tFournisseur\tStatut\n";

foreach ($stmt->fetchAll() as $row) {
    echo "{$row['id_commande']}\t{$row['date_commande']}\t{$row['fournisseur']}\t{$row['statut']}\n";
}
exit();
