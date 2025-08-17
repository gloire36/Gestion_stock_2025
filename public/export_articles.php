<?php
require_once '../config/config.php';

$type = $_GET['type'] ?? 'pdf';

// Récupération des données
$stmt = $pdo->query("
    SELECT A.nom, A.reference, A.quantite, A.etat, A.date_expiration, F.nom AS fournisseur
    FROM Article A
    JOIN Fournisseur F ON A.id_fournisseur = F.id_fournisseur
");
$articles = $stmt->fetchAll();

if ($type === 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=articles_export.xls");

    echo "Nom\tRéférence\tQuantité\tÉtat\tExpiration\tFournisseur\n";
    foreach ($articles as $a) {
        echo "{$a['nom']}\t{$a['reference']}\t{$a['quantite']}\t{$a['etat']}\t{$a['date_expiration']}\t{$a['fournisseur']}\n";
    }
    exit();
}

if ($type === 'pdf') {
    require_once '../vendor/tcpdf/tcpdf.php';

    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);
    $html = "<h2>Liste des articles</h2><table border='1' cellpadding='4'>
            <tr><th>Nom</th><th>Réf.</th><th>Qte</th><th>État</th><th>Expiration</th><th>Fournisseur</th></tr>";

    foreach ($articles as $a) {
        $html .= "<tr>
                    <td>{$a['nom']}</td>
                    <td>{$a['reference']}</td>
                    <td>{$a['quantite']}</td>
                    <td>{$a['etat']}</td>
                    <td>{$a['date_expiration']}</td>
                    <td>{$a['fournisseur']}</td>
                  </tr>";
    }

    $html .= "</table>";
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('articles.pdf', 'D');
    exit();
}
