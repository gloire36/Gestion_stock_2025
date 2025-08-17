<?php
require_once __DIR__ . '/../../config/config.php';

class Agent {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM Agent_Entrepot")->fetchAll();
    }

    public function create($nom, $identifiant) {
        $stmt = $this->pdo->prepare("INSERT INTO Agent_Entrepot (nom, identifiant) VALUES (?, ?)");
        return $stmt->execute([$nom, $identifiant]);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Agent_Entrepot WHERE id_agent = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $nom, $identifiant) {
        $stmt = $this->pdo->prepare("UPDATE Agent_Entrepot SET nom = ?, identifiant = ? WHERE id_agent = ?");
        return $stmt->execute([$nom, $identifiant, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Agent_Entrepot WHERE id_agent = ?");
        return $stmt->execute([$id]);
    }
}
