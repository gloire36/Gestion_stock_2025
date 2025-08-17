<?php
require_once __DIR__ . '/../../config/config.php';

class Notification {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // ➕ Ajouter une notification
    public function ajouter($message, $cause, $id_fournisseur, $id_article) {
        $stmt = $this->pdo->prepare("
            INSERT INTO Notification (message, cause, id_fournisseur, id_article)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$message, $cause, $id_fournisseur, $id_article]);
    }

    // 🔄 Récupérer toutes les notifications avec nom article et fournisseur
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT N.*, A.nom AS nom_article, F.nom AS nom_fournisseur 
            FROM Notification N
            JOIN Article A ON A.id_article = N.id_article
            JOIN Fournisseur F ON F.id_fournisseur = N.id_fournisseur
            ORDER BY date_envoi DESC
        ");
        return $stmt->fetchAll();
    }

    // 🔁 Synchroniser les alertes de seuil
    public function synchroniserAlertesSeuil() {
        $sql = "SELECT A.id_article, A.nom, A.quantite, A.id_fournisseur, S.seuil_min
                FROM Article A
                JOIN Stock S ON A.id_stock = S.id_stock";
        $articles = $this->pdo->query($sql)->fetchAll();

        foreach ($articles as $a) {
            $id_article = $a['id_article'];
            $quantite = $a['quantite'];
            $seuil = $a['seuil_min'];

            if ($quantite >= $seuil) {
                // ✅ Supprimer toute notification si stock est suffisant
                $del = $this->pdo->prepare("DELETE FROM Notification WHERE id_article = ? AND cause = 'Seuil'");
                $del->execute([$id_article]);
            } else {
                // ⚠️ Ajouter une alerte si non existante
                $check = $this->pdo->prepare("SELECT COUNT(*) FROM Notification WHERE id_article = ? AND cause = 'Seuil'");
                $check->execute([$id_article]);
                $existe = $check->fetchColumn();

                if ($existe == 0) {
                    $message = "⚠️ Le stock de l'article *{$a['nom']}* est insuffisant : {$quantite} unités (seuil = {$seuil})";
                    $insert = $this->pdo->prepare("
                        INSERT INTO Notification (message, cause, id_fournisseur, id_article)
                        VALUES (?, 'Seuil', ?, ?)
                    ");
                    $insert->execute([$message, $a['id_fournisseur'], $id_article]);
                }
            }
        }
    }

    // (optionnel) Liste uniquement des alertes seuil
    public function getAlertesSeuil() {
        $stmt = $this->pdo->query("
            SELECT N.*, A.nom AS nom_article, F.nom AS nom_fournisseur 
            FROM Notification N
            JOIN Article A ON A.id_article = N.id_article
            JOIN Fournisseur F ON F.id_fournisseur = N.id_fournisseur
            WHERE cause = 'Seuil'
            ORDER BY date_envoi DESC
        ");
        return $stmt->fetchAll();
    }
    public function ajouterSiNonExiste($id_article, $id_fournisseur, $nom_article, $quantite) {
    // Vérifie si une notif existe déjà pour ce seuil
    $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Notification WHERE cause = 'Seuil' AND id_article = ?");
    $stmt->execute([$id_article]);
    if ($stmt->fetchColumn() == 0) {
        $msg = "⚠️ Le stock de l'article *$nom_article* est en dessous du seuil minimum ($quantite unités)";
        $this->ajouter($msg, 'Seuil', $id_fournisseur, $id_article);
    }
}

public function supprimerParArticle($id_article) {
    $stmt = $this->pdo->prepare("DELETE FROM Notification WHERE cause = 'Seuil' AND id_article = ?");
    return $stmt->execute([$id_article]);
}

}
