<?php
require_once 'database.php';
require_once 'auth.php';

require_login();

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération de la catégorie
$stmt = $con->prepare("SELECT * FROM Document_rh WHERE id=?");
$stmt->execute([$id]);
$document_rh = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$document_rh){
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du document RH</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/voir.css">
</head>
<body>

<div class="page-container">

    <div class="card card-view">

        <h2 class="card-title">Détails du document RH</h2>

        <div class="details-container">

            <div class="detail-item">
                <span class="detail-label">ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($document_rh['id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Employé ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($document_rh['employe_id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Type de document</span>
                <span class="detail-value">
                    <?= htmlspecialchars($document_rh['type_document']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Titre</span>
                <span class="detail-value">
                    <?= htmlspecialchars($document_rh['titre']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Fichier</span>
                <span class="detail-value">
                    <?= htmlspecialchars($document_rh['fichier']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date d'inscription</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($document_rh['created_at'])) ?>
                </span>
            </div>

        </div>

        <div class="admin-actions">
            <a href="dashboard.php" class="btn-secondary retour">
                Retour à la liste
            </a>
        </div>

    </div>

</div>

</body>
</html>
