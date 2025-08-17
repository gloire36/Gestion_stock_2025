<?php
require_once __DIR__ . 
'/../../config/config.php';
require_once __DIR__ . 
'/../services/NotificationService.php'; // Inclure le NotificationService

class Mouvement {
    private $pdo;
    private $notificationService;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->notificationService = new NotificationService(); // Instancier le service
    }

    // 🔄 Liste des mouvements avec noms liés
    public function getAll() {
        $sql = "SELECT M.*, A.nom AS nom_article, AG.nom AS nom_agent
                FROM Mouvement_Stock M
                JOIN Article A ON M.id_article = A.id_article
                JOIN Agent_Entrepot AG ON M.id_agent = AG.id_agent
                ORDER BY M.date_mouvement DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // 🔍 Liste par article
    public function getByArticle($id_article) {
        $sql = "SELECT M.*, A.nom AS nom_article, AG.nom AS nom_agent
                FROM Mouvement_Stock M
                JOIN Article A ON M.id_article = A.id_article
                JOIN Agent_Entrepot AG ON M.id_agent = AG.id_agent
                WHERE M.id_article = ?
                ORDER BY M.date_mouvement DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_article]);
        return $stmt->fetchAll();
    }

    // ➕ Ajouter un mouvement
    public function create($id_article, $type, $quantite, $id_agent) {
        // 🔍 Infos de l'article
        $articleStmt = $this->pdo->prepare("SELECT nom, quantite, id_stock, id_fournisseur FROM Article WHERE id_article = ?");
        $articleStmt->execute([$id_article]);
        $article = $articleStmt->fetch();

        if (!$article) return false;

        // ⚠️ Empêcher une sortie si stock insuffisant
        if ($type === 'Sortie' && $quantite > $article['quantite']) {
            $_SESSION['mouvement_error'] = "❌ Impossible : la quantité demandée pour la sortie dépasse le stock disponible ({$article['quantite']} unités disponibles).";
            return false;
        }

        // ➕ Enregistrer le mouvement
        $stmt = $this->pdo->prepare("
            INSERT INTO Mouvement_Stock (id_article, type_mouvement, quantite, id_agent)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$id_article, $type, $quantite, $id_agent]);

        // 🔄 Calcul de la nouvelle quantité
        $newQuantite = ($type === 'Entrée')
            ? $article['quantite'] + $quantite
            : $article['quantite'] - $quantite;

        // 🔄 Mise à jour de l'article
        $updateStmt = $this->pdo->prepare("UPDATE Article SET quantite = ? WHERE id_article = ?");
        $updateStmt->execute([$newQuantite, $id_article]);

        // 🔍 Obtenir seuil min
        $seuilStmt = $this->pdo->prepare("SELECT seuil_min FROM Stock WHERE id_stock = ?");
        $seuilStmt->execute([$article['id_stock']]);
        $seuil_min = $seuilStmt->fetchColumn();

        // 🔔 Si Sortie : créer notification si stock < seuil
        if ($type === 'Sortie' && $newQuantite < $seuil_min) {
            $msg = "⚠️ Le stock de l'article *{$article['nom']}* est passé en dessous du seuil minimum : $newQuantite unités (seuil min = $seuil_min)";
            $notifStmt = $this->pdo->prepare("
                INSERT INTO Notification (message, cause, id_fournisseur, id_article)
                VALUES (?, 'Seuil', ?, ?)
            ");
            $notifStmt->execute([$msg, $article['id_fournisseur'], $id_article]);
        }

        // ✅ Si Entrée : supprimer notification de seuil si seuil atteint
        if ($type === 'Entrée' && $newQuantite >= $seuil_min) {
            $deleteStmt = $this->pdo->prepare("
                DELETE FROM Notification 
                WHERE id_article = ? AND cause = 'Seuil'
            ");
            $deleteStmt->execute([$id_article]);
        }

        // 📧 Traiter les notifications après chaque mouvement
        $this->notificationService->traiterNotificationsRuptureStock();

        return true;
    }
}
