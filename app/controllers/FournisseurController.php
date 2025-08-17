<?php
require_once __DIR__ . 
'/../models/Fournisseur.php';

class FournisseurController {
    private $model;

    public function __construct() {
        $this->model = new Fournisseur();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function create($nom, $contact, $email, $delai) {
        return $this->model->create($nom, $contact, $email, $delai);
    }

    public function getById($id) {
        return $this->model->getById($id);
    }

    public function update($id, $nom, $contact, $email, $delai) {
        return $this->model->update($id, $nom, $contact, $email, $delai);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }
}
