<?php
require_once __DIR__ . '/../models/Mouvement.php';

class MouvementController {
    private $model;

    public function __construct() {
        $this->model = new Mouvement();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function create($id_article, $type, $quantite, $id_agent) {
        return $this->model->create($id_article, $type, $quantite, $id_agent);
    }
    public function getByArticle($id_article) {
    return $this->model->getByArticle($id_article);
}

}
