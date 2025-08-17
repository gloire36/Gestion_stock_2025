<?php
require_once __DIR__ . '/../models/Agent.php';

class AgentController {
    private $model;

    public function __construct() {
        $this->model = new Agent();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function create($nom, $identifiant) {
        return $this->model->create($nom, $identifiant);
    }

    public function getById($id) {
        return $this->model->getById($id);
    }

    public function update($id, $nom, $identifiant) {
        return $this->model->update($id, $nom, $identifiant);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
