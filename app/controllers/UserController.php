<?php
require_once __DIR__ . '/../models/Utilisateur.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new Utilisateur();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function getOne($id) {
        return $this->model->getById($id);
    }

    public function update($id, $nom, $email, $role) {
        return $this->model->update($id, $nom, $email, $role);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }

    public function deleteIfAgent($id) {
        $user = $this->model->getById($id);
        if ($user && $user['role'] === 'Agent') {
            return $this->model->delete($id);
        }
        return false;
    }

    public function create($nom, $email, $password, $role) {
        return $this->model->register($nom, $email, $password, $role);
    }
}
