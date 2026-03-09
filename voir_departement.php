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
$stmt = $con->prepare("SELECT * FROM Departements WHERE id=?");
$stmt->execute([$id]);
$departement = $stmt->fetch(PDO::FETCH_ASSOC);


if(!$departement){
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du département</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/voir.css">
</head>
<body>

<div class="page-container">

    <div class="card card-view">

        <h2 class="card-title">Détails du département</h2>

        <div class="details-container">

            <div class="detail-item">
                <span class="detail-label">ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($departement['id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nom</span>
                <span class="detail-value">
                    <?= htmlspecialchars($departement['nom']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Responsable ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($departement['manager_id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Budget</span>
                <span class="detail-value">
                    <?= htmlspecialchars($departement['budget']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date de création</span>
                <span class="detail-value">
                    <?= htmlspecialchars($departement['created_at']) ?>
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
