<?php
require_once __DIR__ . '/../../config/config.php';

class Stock {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM Stock")->fetchAll();
    }

    public function create($min, $max) {
        $stmt = $this->pdo->prepare("INSERT INTO Stock (seuil_min, seuil_max) VALUES (?, ?)");
        return $stmt->execute([$min, $max]);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Stock WHERE id_stock = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $min, $max) {
        $stmt = $this->pdo->prepare("UPDATE Stock SET seuil_min = ?, seuil_max = ? WHERE id_stock = ?");
        return $stmt->execute([$min, $max, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Stock WHERE id_stock = ?");
        return $stmt->execute([$id]);
    }
}
