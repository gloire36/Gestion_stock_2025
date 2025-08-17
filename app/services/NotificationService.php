<?php
require_once __DIR__ . 
'/EmailService.php';
require_once __DIR__ . 
'/../../config/config.php';

class NotificationService {
    private $pdo;
    private $emailService;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->emailService = new EmailService();
    }
    
    /**
     * Traite toutes les notifications de rupture de stock non traitées
     * et envoie les e-mails aux fournisseurs concernés
     */
    public function traiterNotificationsRuptureStock() {
        try {
            // Récupérer toutes les notifications de rupture non traitées
            $notifications = $this->getNotificationsRuptureNonTraitees();
            
            if (empty($notifications)) {
                return [
'success' => true, 
'message' => 'Aucune notification de rupture à traiter.'];
            }
            
            // Grouper les notifications par fournisseur
            $notificationsParFournisseur = $this->grouperParFournisseur($notifications);
            
            $resultats = [];
            
            foreach ($notificationsParFournisseur as $idFournisseur => $infos) {
                $resultat = $this->envoyerEmailFournisseur($idFournisseur, $infos[
'fournisseur'], $infos[
'articles']);
                $resultats[] = $resultat;
                
                if ($resultat[
'success']) {
                    // Marquer les notifications comme traitées
                    $this->marquerNotificationsTraitees($infos[
'notification_ids']);
                }
            }
            
            return [
'success' => true, 
'resultats' => $resultats];
            
        } catch (Exception $e) {
            error_log("Erreur dans traiterNotificationsRuptureStock : " . $e->getMessage());
            return [
'success' => false, 
'error' => $e->getMessage()];
        }
    }
    
    /**
     * Récupère toutes les notifications de rupture de stock non traitées
     */
    private function getNotificationsRuptureNonTraitees() {
        $sql = "
            SELECT 
                n.id_notification,
                n.message,
                n.id_fournisseur,
                n.id_article,
                f.nom as nom_fournisseur,
                f.email as email_fournisseur,
                a.nom as nom_article,
                a.reference as reference_article,
                a.quantite as quantite_actuelle,
                s.seuil_min
            FROM Notification n
            JOIN Fournisseur f ON n.id_fournisseur = f.id_fournisseur
            JOIN Article a ON n.id_article = a.id_article
            JOIN Stock s ON a.id_stock = s.id_stock
            WHERE n.cause = 'Seuil' 
            AND n.traite = 0
            ORDER BY f.id_fournisseur, a.nom
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Groupe les notifications par fournisseur
     */
    private function grouperParFournisseur($notifications) {
        $groupes = [];
        
        foreach ($notifications as $notification) {
            $idFournisseur = $notification[
'id_fournisseur'];
            
            if (!isset($groupes[$idFournisseur])) {
                $groupes[$idFournisseur] = [
                    
'fournisseur' => [
                        
'nom' => $notification[
'nom_fournisseur'],
                        
'email' => $notification[
'email_fournisseur']
                    ],
                    
'articles' => [],
                    
'notification_ids' => []
                ];
            }
            
            $groupes[$idFournisseur][
'articles'][] = [
                
'nom' => $notification[
'nom_article'],
                
'reference' => $notification[
'reference_article'],
                
'quantite' => $notification[
'quantite_actuelle'],
                
'seuil_min' => $notification[
'seuil_min']
            ];
            
            $groupes[$idFournisseur][
'notification_ids'][] = $notification[
'id_notification'];
        }
        
        return $groupes;
    }
    
    /**
     * Envoie un e-mail à un fournisseur pour les articles en rupture
     */
    private function envoyerEmailFournisseur($idFournisseur, $fournisseur, $articles) {
        try {
            if (empty($fournisseur[
'email'])) {
                return [
                    
'success' => false,
                    
'fournisseur' => $fournisseur[
'nom'],
                    
'error' => 'Adresse e-mail manquante pour ce fournisseur'
                ];
            }
            
            $success = $this->emailService->envoyerNotificationRuptureStock(
                $fournisseur[
'email'],
                $fournisseur[
'nom'],
                $articles
            );
            
            if ($success) {
                // Enregistrer dans les logs
                $this->enregistrerLogEnvoi($idFournisseur, $fournisseur[
'email'], count($articles));
                
                return [
                    
'success' => true,
                    
'fournisseur' => $fournisseur[
'nom'],
                    
'email' => $fournisseur[
'email'],
                    
'nb_articles' => count($articles)
                ];
            } else {
                return [
                    
'success' => false,
                    
'fournisseur' => $fournisseur[
'nom'],
                    
'error' => 'Échec de l\'envoi de l\'e-mail'
                ];
            }
            
        } catch (Exception $e) {
            return [
                
'success' => false,
                
'fournisseur' => $fournisseur[
'nom'],
                
'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Marque les notifications comme traitées
     */
    private function marquerNotificationsTraitees($notificationIds) {
        if (empty($notificationIds)) return;
        
        $placeholders = str_repeat(
'?,', count($notificationIds) - 1) . 
'?';
        $sql = "UPDATE Notification SET traite = 1, date_traitement = NOW() WHERE id_notification IN ($placeholders)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($notificationIds);
    }
    
    /**
     * Enregistre un log de l'envoi d'e-mail
     */
    private function enregistrerLogEnvoi($idFournisseur, $email, $nbArticles) {
        $sql = "
            INSERT INTO Log_Email (id_fournisseur, email_destinataire, type_email, nb_articles, date_envoi)
            VALUES (?, ?, 'rupture_stock', ?, NOW())
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$idFournisseur, $email, $nbArticles]);
    }
    
    /**
     * Obtient un résumé des notifications en attente
     */
    public function getResumeNotificationsEnAttente() {
        $sql = "
            SELECT 
                COUNT(*) as total_notifications,
                COUNT(DISTINCT id_fournisseur) as nb_fournisseurs,
                COUNT(DISTINCT id_article) as nb_articles
            FROM Notification 
            WHERE cause = 'Seuil' AND traite = 0
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
