<?php
// ✔️ FICHIER : app/models/Categorie.php
require_once __DIR__ . '/../../config/config.php';

class Categorie {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM Categorie ORDER BY nom ASC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Categorie WHERE id_categorie = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($nom, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO Categorie (nom, description) VALUES (?, ?)");
        return $stmt->execute([$nom, $description]);
    }

    public function update($id, $nom, $description) {
        $stmt = $this->pdo->prepare("UPDATE Categorie SET nom=?, description=? WHERE id_categorie=?");
        return $stmt->execute([$nom, $description, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Categorie WHERE id_categorie = ?");
        return $stmt->execute([$id]);
    }
}
