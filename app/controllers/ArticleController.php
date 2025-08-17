<?php
require_once __DIR__ . '/../models/Article.php';

class ArticleController {
    private $model;

    public function __construct() {
        $this->model = new Article();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function getOne($id) {
        return $this->model->getById($id);
    }

    public function getStocks() {
        return $this->model->getStocks();
    }

    public function getFournisseurs() {
        return $this->model->getFournisseurs();
    }

    // ✅ Nouvelle méthode pour récupérer les catégories
    public function getCategories() {
        return $this->model->getCategories();
    }

    // ✅ On ajoute le champ catégorie dans insert
    public function insert($nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie = null) {
        return $this->model->insert($nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie);
    }

    // ✅ On ajoute le champ catégorie dans update
    public function update($id, $nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie = null) {
        return $this->model->update($id, $nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }

    public function search($mot) {
        return $this->model->search($mot);
    }

    public function genererAlertes() {
        return $this->model->genererAlertes();
    }

    public function detecterDefautsEtPerimes() {
        $this->model->traiterDefectueuxEtPerimes();
    }

    public function genererNotifications() {
        $this->model->genererNotifications();
    }
    public function updateQuantite($id_article, $quantite) {
    return $this->model->updateQuantite($id_article, $quantite);
}
public function ajouterQuantite($id_article, $ajout) {
    $article = $this->getOne($id_article);
    $nouvelleQuantite = $article['quantite'] + $ajout;
    return $this->updateQuantite($id_article, $nouvelleQuantite);
}

}
