<?php
require_once __DIR__ . 
'/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->configureMailer();
    }
    
    private function configureMailer() {
        try {
            // Configuration SMTP pour Gmail
            $this->mail->isSMTP();
            $this->mail->Host       = 'smtp.gmail.com';
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = 'gloirekalonji71@gmail.com'; // Votre adresse Gmail
            $this->mail->Password   = 'oexl ktbf xffx woaj'; // Votre mot de passe d\'application Google
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = 587;
            $this->mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Configuration de l\'expéditeur
            $this->mail->setFrom('gloirekalonji71@gmail.com', 'Système de Gestion de Stock');
            
            // Configuration de l\'encodage
            $this->mail->CharSet = 'UTF-8';
            
        } catch (Exception $e) {
            throw new Exception("Erreur de configuration email : " . $e->getMessage());
        }
    }
    
    public function envoyerNotificationRuptureStock($emailFournisseur, $nomFournisseur, $articlesEnRupture) {
        try {
            // Destinataire
            $this->mail->addAddress($emailFournisseur, $nomFournisseur);
            
            // Sujet
            $this->mail->Subject = 'Alerte : Articles en rupture de stock';
            
            // Corps du message HTML
            $this->mail->isHTML(true);
            $this->mail->Body = $this->genererCorpsEmailRupture($nomFournisseur, $articlesEnRupture);
            
            // Version texte alternative
            $this->mail->AltBody = $this->genererCorpsEmailRuptureTexte($nomFournisseur, $articlesEnRupture);
            
            // Envoi
            $this->mail->send();
            
            // Nettoyer pour le prochain envoi
            $this->mail->clearAddresses();
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email : " . $e->getMessage());
            return false;
        }
    }
    
    private function genererCorpsEmailRupture($nomFournisseur, $articlesEnRupture) {
        $html = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .article { background-color: #fff3cd; padding: 10px; margin: 10px 0; border-left: 4px solid #ffc107; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class=\'header\'>
                <h2>🚨 Alerte Rupture de Stock</h2>
            </div>
            <div class=\'content\'>
                <p>Bonjour <strong>" . htmlspecialchars($nomFournisseur) . "</strong>,</p>
                
                <p>Nous vous informons que les articles suivants sont actuellement en rupture de stock ou proche de la rupture :</p>
                
                <div>";
        
        foreach ($articlesEnRupture as $article) {
            $html .= "
                <div class=\'article\'>
                    <strong>" . htmlspecialchars($article['nom']) . "</strong>  

                    Référence : " . htmlspecialchars($article['reference']) . "  

                    Quantité actuelle : " . $article['quantite'] . "  

                    Seuil minimum : " . $article['seuil_min'] . "
                </div>";
        }
        
        $html .= "
                </div>
                
                <p>Merci de bien vouloir préparer une commande de réapprovisionnement dans les plus brefs délais.</p>
                
                <p>Cordialement,  

                <strong>Équipe Gestion de Stock</strong></p>
            </div>
            <div class=\'footer\'>
                <p>Cet email a été généré automatiquement par le système de gestion de stock.</p>
            </div>
        </body>
        </html>";
        
        return $html;
    }
    
    private function genererCorpsEmailRuptureTexte($nomFournisseur, $articlesEnRupture) {
        $texte = "ALERTE RUPTURE DE STOCK\n\n";
        $texte .= "Bonjour " . $nomFournisseur . ",\n\n";
        $texte .= "Nous vous informons que les articles suivants sont actuellement en rupture de stock ou proche de la rupture :\n\n";
        
        foreach ($articlesEnRupture as $article) {
            $texte .= "- " . $article['nom'] . "\n";
            $texte .= "  Référence : " . $article['reference'] . "\n";
            $texte .= "  Quantité actuelle : " . $article['quantite'] . "\n";
            $texte .= "  Seuil minimum : " . $article['seuil_min'] . "\n\n";
        }
        
        $texte .= "Merci de bien vouloir préparer une commande de réapprovisionnement dans les plus brefs délais.\n\n";
        $texte .= "Cordialement,\nÉquipe Gestion de Stock\n\n";
        $texte .= "Cet email a été généré automatiquement par le système de gestion de stock.";
        
        return $texte;
    }
}
