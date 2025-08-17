<?php
require_once __DIR__ . '/../../config/config.php';

class Commande {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT C.*, F.nom AS fournisseur 
                FROM Commande C 
                JOIN Fournisseur F ON C.id_fournisseur = F.id_fournisseur 
                ORDER BY date_commande DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create($id_fournisseur) {
        $stmt = $this->pdo->prepare("INSERT INTO Commande (id_fournisseur, statut) VALUES (?, 'En attente')");
        return $stmt->execute([$id_fournisseur]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Commande WHERE id_commande = ?");
        return $stmt->execute([$id]);
    }
        public function countAll() {
    return $this->pdo->query("SELECT COUNT(*) FROM Commande")->fetchColumn();
}
public function getById($id) {
    $sql = "SELECT C.*, F.nom AS nom_fournisseur
            FROM Commande C
            JOIN Fournisseur F ON C.id_fournisseur = F.id_fournisseur
            WHERE C.id_commande = ?";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

public function getArticlesByCommande($id_commande) {
    $sql = "SELECT CA.*, A.nom, A.reference
            FROM Commande_Article CA
            JOIN Article A ON CA.id_article = A.id_article
            WHERE CA.id_commande = ?";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$id_commande]);
    return $stmt->fetchAll();
}
public function createCommande($id_fournisseur, $articles, $quantites) {
    $this->pdo->beginTransaction();

    // 1. Créer la commande
    $stmt = $this->pdo->prepare("INSERT INTO Commande (id_fournisseur, statut) VALUES (?, 'En attente')");
    $stmt->execute([$id_fournisseur]);
    $id_commande = $this->pdo->lastInsertId();

    // 2. Enregistrer les articles
    $stmtItem = $this->pdo->prepare("INSERT INTO Commande_Article (id_commande, id_article, quantite) VALUES (?, ?, ?)");

    foreach ($articles as $index => $id_article) {
        $quantite = (int)$quantites[$index];
        $stmtItem->execute([$id_commande, $id_article, $quantite]);
    }

    $this->pdo->commit();
    return $id_commande;
}


}

