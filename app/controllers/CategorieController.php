<?php
require_once __DIR__ . '/../models/Categorie.php';

class CategorieController {
    private $model;

    public function __construct() {
        $this->model = new Categorie();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function getOne($id) {
        return $this->model->getById($id);
    }

    public function create($nom, $description) {
        return $this->model->insert($nom, $description);
    }

    public function update($id, $nom, $description) {
        return $this->model->update($id, $nom, $description);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
