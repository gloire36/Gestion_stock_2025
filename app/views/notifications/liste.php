<?php
require_once __DIR__ . '/../../controllers/NotificationController.php';
$notif = new NotificationController();

$notifications = $notif->getAll();
?>

<div class="container mt-4">
    <h3>🔔 Notifications / Alertes</h3>

    <a href="dashboard.php?page=generer_alertes" class="btn btn-warning mb-3">
        🔁 Générer alertes manuellement
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Article</th>
                <th>Fournisseur</th>
                <th>Cause</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notifications as $n): ?>
                <tr>
                    <td><?= $n['date_envoi'] ?></td>
                    <td><?= $n['nom_article'] ?></td>
                    <td><?= $n['nom_fournisseur'] ?></td>
                    <td><span class="badge bg-info"><?= $n['cause'] ?></span></td>
                    <td><?= $n['message'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
