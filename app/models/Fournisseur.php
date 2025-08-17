<?php
require_once __DIR__ . '/../../config/config.php';

class Fournisseur {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM Fournisseur")->fetchAll();
    }

    public function create($nom, $contact, $email, $delai) {
       $stmt = $this->pdo->prepare("INSERT INTO Fournisseur (nom, contact, email, delai_livraison) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nom, $contact, $email, $delai]);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Fournisseur WHERE id_fournisseur = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM Fournisseur WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function update($id, $nom, $contact, $email, $delai) {
        $stmt = $this->pdo->prepare("UPDATE Fournisseur SET nom = ?, contact = ?, email = ?, delai_livraison = ? WHERE id_fournisseur = ?");
        return $stmt->execute([$nom, $contact, $email, $delai, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Fournisseur WHERE id_fournisseur = ?");
        return $stmt->execute([$id]);
    }
}
