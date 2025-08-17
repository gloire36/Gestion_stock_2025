<?php

class AuthService {
    public static function checkRole($requiredRole) {
        if (!isset($_SESSION['user_role'])) {
            header('Location: index.php'); // Rediriger vers la page de connexion si non connecté
            exit();
        }
        $userRole = $_SESSION['user_role'];
        
        $roles = ['Agent' => 1, 'Gestionnaire' => 2, 'Admin' => 3];

        if (!isset($roles[$userRole]) || !isset($roles[$requiredRole]) || $roles[$userRole] < $roles[$requiredRole]) {
            header('Location: index.php?route=unauthorized'); // Rediriger vers une page d'accès non autorisé
            exit();
        }
    }

    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin';
    }

    public static function isGestionnaire() {
        return isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Gestionnaire' || $_SESSION['user_role'] === 'Admin');
    }

    public static function isAgent() {
        return isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Agent' || $_SESSION['user_role'] === 'Gestionnaire' || $_SESSION['user_role'] === 'Admin');
    }
}

