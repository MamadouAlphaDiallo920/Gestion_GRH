<?php

require_once 'database.php';
require_once 'auth.php';

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $con->prepare("SELECT * FROM Employes WHERE statut='ACTIF'");
$stmt->execute();
$employesActifs = $stmt->fetchAll();

$stmt = $con->prepare("SELECT * FROM Employes");
$stmt->execute();
$employes = $stmt->fetchAll();

$stmt = $con->prepare("SELECT * FROM Conges WHERE statut='EN_ATTENTE'");
$stmt->execute();
$congesAttente = $stmt->fetchAll();

$stmt = $con->prepare("SELECT * FROM Presences WHERE date=now()");
$stmt->execute();
$presenceJour = $stmt->fetchAll();

$stmt = $con->prepare("SELECT * FROM Document_rh");
$stmt->execute();
$documentRecents = $stmt->fetchAll();


// Récupération du rôle
$role = $_SESSION['user_role'];

// Récupération du nom
$nom = $_SESSION['user_nom'];
$prenom = $_SESSION['user_prenom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Système RH</title>
    <link rel="stylesheet" href="style/style1.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">

        <h3>Système RH</h3>

        <ul>

            <li><a href="dashboard.php">Tableau de bord</a></li>

            <?php if($role === 'ADMIN') : ?>
                <li><a href="#" class="menu-link" data-page="users.php">Utilisateurs</a></li>
            <?php endif; ?>

            <?php if($role === 'ADMIN' || $role === 'RH') : ?>
                <li><a href="#" class="menu-link" data-page="employes.php">Employés</a></li>
                <li><a href="#" class="menu-link" data-page="departements.php">Départements</a></li>
            <?php endif; ?>

            <?php if(in_array($role, ['ADMIN','RH','EMPLOYE'])) : ?>
                <li><a href="#" class="menu-link" data-page="conges.php">Congés</a></li>
                <li><a href="#" class="menu-link" data-page="presences.php">Présences</a></li>
                <li><a href="#" class="menu-link" data-page="documents.php">Documents RH</a></li>
            <?php endif; ?>

            <li><a href="login.php">Déconnexion</a></li>

        </ul>

    </aside>

    <main class="content" id="main-content">

        <div class="topbar">
            <span>Bienvenue <?= htmlspecialchars($prenom . " " . $nom) ?> (<?= $role ?>)</span>
        </div>

        <div class="dashboard-cards">

            <div class="card">Employés actifs(<?= htmlspecialchars(count($employesActifs))  ?>)</div>
            <div class="card">Employés actifs(<?= htmlspecialchars(count($employes))  ?>)</div>
            <div class="card">Congés en attente(<?= htmlspecialchars(count($congesAttente))  ?>)</div>
            <div class="card">Présences du jour(<?= htmlspecialchars(count($presenceJour))  ?>)</div>
            <div class="card">Documents récents(<?= htmlspecialchars(count($documentRecents))  ?>)</div>
            <div class="card">Documents(<?= htmlspecialchars(count($documentRecents))  ?>)</div>

        </div>

    </main>

</div>
<script src="dashboard.js"></script>
</body>
</html>