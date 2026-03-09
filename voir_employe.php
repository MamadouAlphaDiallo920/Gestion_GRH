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
$stmt = $con->prepare("SELECT * FROM Employes WHERE id=?");
$stmt->execute([$id]);
$employe = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupération de User associé à l'employe
$stmt = $con->prepare("SELECT * FROM Users WHERE id=?");
$stmt->execute([$employe['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$employe){
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'employé</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/voir.css">
</head>
<body>

<div class="page-container">

    <div class="card card-view">

        <h2 class="card-title">Détails de l'employé</h2>

        <div class="details-container">

            <div class="detail-item">
                <span class="detail-label">ID</span>
                <span class="detail-value">
                    <?= htmlspecialchars($employe['id']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nom</span>
                <span class="detail-value">
                    <?= htmlspecialchars($user['nom']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Prenom</span>
                <span class="detail-value">
                    <?= htmlspecialchars($user['prenom']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value">
                    <?= htmlspecialchars($user['email']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Téléphone</span>
                <span class="detail-value">
                    <?= htmlspecialchars($user['telephone']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Role</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($user['role'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date d'inscription</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($user['created_at'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date d'embauche</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($employe['employe_at'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Poste</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($employe['poste'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Salaire</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($employe['salaire'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Type de contrat</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($employe['type_contrat'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Statut</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($employe['statut'])) ?>
                </span>
            </div>

            <!-- <div class="detail-item">
                <span class="detail-label">Mot de passe</span>
                <span class="detail-value description-block">
                    <?= nl2br(htmlspecialchars($user['mot_de_passe'])) ?>
                </span>
            </div> -->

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
