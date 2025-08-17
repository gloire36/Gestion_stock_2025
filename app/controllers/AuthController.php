<?php
require_once __DIR__ . '/../models/Utilisateur.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new Utilisateur();
    }

    // Enregistrement (mot de passe en clair, non recommandé pour production)
    public function register($nom, $email, $password, $role) {
        return $this->userModel->register($nom, $email, $password, $role);
    }

    // Connexion
    public function login($email, $password) {
        $user = $this->userModel->login($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
        }
        return $user;
    }

    // Déconnexion
    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }
}


