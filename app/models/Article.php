<?php
require_once __DIR__ . '/../../config/config.php';

class Article {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // ✅ Récupérer tous les articles avec fournisseur, stock et catégorie
    public function getAll() {
        $sql = "
            SELECT A.*, F.nom AS nom_fournisseur, C.nom AS nom_categorie, S.seuil_min, S.seuil_max
            FROM Article A
            JOIN Fournisseur F ON A.id_fournisseur = F.id_fournisseur
            JOIN Stock S ON A.id_stock = S.id_stock
            LEFT JOIN Categorie C ON A.id_categorie = C.id_categorie
        ";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Article WHERE id_article = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO Article (nom, reference, quantite, date_expiration, etat, id_stock, id_fournisseur, id_categorie)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie]);
    }

    public function update($id, $nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie = null) {
        $stmt = $this->pdo->prepare("
            UPDATE Article SET nom=?, reference=?, quantite=?, date_expiration=?, etat=?, id_stock=?, id_fournisseur=?, id_categorie=?
            WHERE id_article=?
        ");
        return $stmt->execute([$nom, $ref, $qte, $date_exp, $etat, $stock, $fournisseur, $categorie, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM Article WHERE id_article = ?");
        return $stmt->execute([$id]);
    }

    public function getStocks() {
        return $this->pdo->query("SELECT * FROM Stock")->fetchAll();
    }

    public function getFournisseurs() {
        return $this->pdo->query("SELECT * FROM Fournisseur")->fetchAll();
    }

    public function getCategories() {
        return $this->pdo->query("SELECT * FROM Categorie")->fetchAll();
    }

    public function search($mot) {
        $mot = '%' . $mot . '%';
        $stmt = $this->pdo->prepare("
            SELECT A.*, F.nom AS nom_fournisseur, C.nom AS nom_categorie, S.seuil_min, S.seuil_max
            FROM Article A
            JOIN Fournisseur F ON A.id_fournisseur = F.id_fournisseur
            JOIN Stock S ON A.id_stock = S.id_stock
            LEFT JOIN Categorie C ON A.id_categorie = C.id_categorie
            WHERE A.nom LIKE ? OR A.reference LIKE ? OR F.nom LIKE ? OR A.etat LIKE ?
        ");
        $stmt->execute([$mot, $mot, $mot, $mot]);
        return $stmt->fetchAll();
    }

    public function getQuantiteReelle($id_article) {
        $sql = "
            SELECT 
                SUM(CASE WHEN type_mouvement = 'Entrée' THEN quantite ELSE -quantite END) AS qte
            FROM Mouvement_Stock
            WHERE id_article = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_article]);
        return (int) $stmt->fetchColumn();
    }

    // 🔔 Générer les alertes
    public function genererAlertes() {
        $articles = $this->getAll();
        $dateNow = date('Y-m-d');

        foreach ($articles as $a) {
            $id = $a['id_article'];
            $fid = $a['id_fournisseur'];

            if ($a['quantite'] < $a['seuil_min']) {
                $this->ajouterNotification("Stock en dessous du seuil pour " . $a['nom'], 'Seuil', $fid, $id);
            }

            if ($a['etat'] === 'Défectueux') {
                $this->ajouterNotification("Article défectueux détecté : " . $a['nom'], 'Défectueux', $fid, $id);
            }

            if ($a['etat'] === 'Périmé' || ($a['date_expiration'] && $a['date_expiration'] < $dateNow)) {
                $this->ajouterNotification("Article périmé : " . $a['nom'], 'Périmé', $fid, $id);
            }
        }
    }

    private function ajouterNotification($message, $cause, $id_fournisseur, $id_article) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Notification WHERE message = ? AND id_article = ?");
        $stmt->execute([$message, $id_article]);
        if ($stmt->fetchColumn() == 0) {
            $stmt = $this->pdo->prepare("
                INSERT INTO Notification (message, cause, id_fournisseur, id_article)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$message, $cause, $id_fournisseur, $id_article]);
        }
    }

    public function traiterDefectueuxEtPerimes() {
        $articles = $this->getAll();
        $today = date('Y-m-d');

        foreach ($articles as $a) {
            if ($a['etat'] === 'Défectueux') {
                $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Produit_Defectueux WHERE id_article = ?");
                $stmt->execute([$a['id_article']]);
                if ($stmt->fetchColumn() == 0) {
                    $stmt = $this->pdo->prepare("INSERT INTO Produit_Defectueux (id_article, date_detection, description) VALUES (?, ?, ?)");
                    $stmt->execute([$a['id_article'], $today, 'Détection auto']);
                }
            }

            if ($a['etat'] === 'Périmé' || ($a['date_expiration'] && $a['date_expiration'] < $today)) {
                $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Produit_Perime WHERE id_article = ?");
                $stmt->execute([$a['id_article']]);
                if ($stmt->fetchColumn() == 0) {
                    $stmt = $this->pdo->prepare("INSERT INTO Produit_Perime (id_article, date_peremption) VALUES (?, ?)");
                    $stmt->execute([$a['id_article'], $a['date_expiration']]);
                }
            }
        }
    }

    public function genererNotifications() {
        $today = date('Y-m-d');

        // Seuil
        $sql = "SELECT A.*, S.seuil_min, F.id_fournisseur FROM Article A
                JOIN Stock S ON A.id_stock = S.id_stock
                JOIN Fournisseur F ON A.id_fournisseur = F.id_fournisseur
                WHERE A.quantite < S.seuil_min";
        foreach ($this->pdo->query($sql) as $a) {
            $this->creerNotification("Article en dessous du seuil minimum", 'Seuil', $a['id_article'], $a['id_fournisseur']);
        }

        // Périmé
        $sql2 = "SELECT * FROM Article WHERE date_expiration IS NOT NULL AND date_expiration < ?";
        $stmt2 = $this->pdo->prepare($sql2);
        $stmt2->execute([$today]);
        foreach ($stmt2->fetchAll() as $a) {
            $this->creerNotification("Article périmé détecté", 'Périmé', $a['id_article'], $a['id_fournisseur']);
        }

        // Défectueux
        $sql3 = "SELECT * FROM Article WHERE etat = 'Défectueux'";
        foreach ($this->pdo->query($sql3) as $a) {
            $this->creerNotification("Article défectueux détecté", 'Défectueux', $a['id_article'], $a['id_fournisseur']);
        }
    }

    private function creerNotification($message, $cause, $id_article, $id_fournisseur) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Notification WHERE id_article = ? AND cause = ?");
        $stmt->execute([$id_article, $cause]);
        if ($stmt->fetchColumn() == 0) {
            $stmt2 = $this->pdo->prepare("
                INSERT INTO Notification (message, cause, id_article, id_fournisseur)
                VALUES (?, ?, ?, ?)
            ");
            $stmt2->execute([$message, $cause, $id_article, $id_fournisseur]);
        }
    }
    public function updateQuantite($id_article, $nouvelle_qte) {
    $stmt = $this->pdo->prepare("UPDATE Article SET quantite = ? WHERE id_article = ?");
    return $stmt->execute([$nouvelle_qte, $id_article]);
}


}
