<?php
require_once __DIR__ . '/../../config/config.php';

class Utilisateur {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Enregistrement d'un utilisateur (mot de passe stocké en clair)
    public function register($nom, $email, $password, $role) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO Utilisateur (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$nom, $email, $password, $role]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Connexion avec mot de passe en clair
    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $password === $user['mot_de_passe']) {
            return $user;
        }

        return false;
    }

    // Liste tous les utilisateurs
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM Utilisateur");
        return $stmt->fetchAll();
    }

    // Supprime un utilisateur
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Utilisateur WHERE id_utilisateur = ?");
        return $stmt->execute([$id]);
    }

    // Récupère un utilisateur
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE id_utilisateur = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Mise à jour d’un utilisateur
    public function update($id, $nom, $email, $role) {
        $stmt = $this->pdo->prepare("UPDATE Utilisateur SET nom = ?, email = ?, role = ? WHERE id_utilisateur = ?");
        return $stmt->execute([$nom, $email, $role, $id]);
    }
}
