<?php
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/Article.php';

class NotificationController {
    private $model;
    private $articleModel;

    public function __construct() {
        $this->model = new Notification();
        $this->articleModel = new Article();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function ajouter($message, $cause, $id_fournisseur, $id_article) {
        return $this->model->ajouter($message, $cause, $id_fournisseur, $id_article);
    }

    // ✅ Synchronisation automatique
    public function synchroniserNotifications() {
        $articles = $this->articleModel->getAll();

        foreach ($articles as $article) {
            $id = $article['id_article'];
            $nom = $article['nom'];
            $quantite = $article['quantite'];
            $id_fournisseur = $article['id_fournisseur'];

            // Si stock < 20 → vérifier si la notif existe déjà, sinon l'ajouter
            if ($quantite < 20) {
                $this->model->ajouterSiNonExiste($id, $id_fournisseur, $nom, $quantite);
            } else {
                // Sinon supprimer la notification si elle existe
                $this->model->supprimerParArticle($id);
            }
        }
    }
}
