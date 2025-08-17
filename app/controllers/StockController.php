<?php
require_once __DIR__ . '/../models/Stock.php';

class StockController {
    private $model;

    public function __construct() {
        $this->model = new Stock();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function create($min, $max) {
        return $this->model->create($min, $max);
    }

    public function getById($id) {
        return $this->model->getById($id);
    }

    public function update($id, $min, $max) {
        return $this->model->update($id, $min, $max);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
