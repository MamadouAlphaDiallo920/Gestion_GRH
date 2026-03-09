<?php
require_once 'database.php';
require_once 'auth.php';

require_login();

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération du departement
$stmt = $con->prepare("SELECT * FROM Presences WHERE id=?");
$stmt->execute([$id]);
$presence = $stmt->fetch(PDO::FETCH_ASSOC);


if(!$presence){
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la présence</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/voir.css">
</head>
<body>

<div class="page-container">

    <div class="card card-view">

        <h2 class="card-title">Détails de la présence</h2>

        <div class="details-container">

            <div class="detail-item">
                <span class="detail-label">ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Employé ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['employe_id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['date']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Heure d'arrivée</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['heure_arrivee']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Heure de départ</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['heure_depart']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Statut</span>
                <span class="detail-value">
                    <?= htmlspecialchars($presence['statut']) ?>
                </span>
            </div>

            <div class="admin-actions">
                <a href="dashboard.php" class="btn-secondary retour">
                    Retour à la liste
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
