<?php
require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Article.php'; // Ajouté pour getArticles()

class CommandeController {
    private $model;

    public function __construct() {
        $this->model = new Commande();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    // ✅ Créer une commande avec articles + quantités
    public function create($fournisseur, $articles = [], $quantites = []) {
        return $this->model->createCommande($fournisseur, $articles, $quantites);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }

    // ✅ Récupérer tous les fournisseurs
    public function getFournisseurs() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM Fournisseur");
        return $stmt->fetchAll();
    }

    // ✅ Récupérer tous les articles pour affichage dans le formulaire
    public function getArticles() {
        $articleModel = new Article();
        return $articleModel->getAll();
    }

    public function changerStatut($id, $statut) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE Commande SET statut = ? WHERE id_commande = ?");
        $stmt->execute([$statut, $id]);
    }

    public function getOne($id) {
        return $this->model->getById($id);
    }

    public function getArticlesByCommande($id_commande) {
        return $this->model->getArticlesByCommande($id_commande);
    }
}
