<?php
require_once 'database.php';
require_once 'auth.php';

$errors = [];
$success = '';

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $arrivee = trim($_POST['arrivee'] ?? ""); 
    

    if(empty($arrivee)){
        $errors[] = "Le champ est obligatoire";
    }else{
        if(empty($errors)){
            $update = $con->prepare("UPDATE Presences SET heure_arrivee=:heure_arrivee, statut=:statut WHERE id=:id");
            $update->execute([
                ':heure_arrivee'=>$arrivee,
                ':statut'=>'PRESENT',
                ':id'=>$id
            ]);
            header("Location: dashboard.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pointer une heure d'arrivée</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Pointer une heure d'arrivée</h2>

        <!-- Messages d'erreur -->
        <?php if(!empty($errors)) : ?>
            <div class="alert error">
                <ul class="error-list">
                    <?php foreach($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <!-- Message succès -->
        <?php if($success) : ?>
            <div class="alert success">
                <?= $success ?>
                <p class="redirect-info">Redirection vers la liste...</p>
            </div>
        <?php endif ?>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Heure d'arrivée</label>
                <input type="time"
                       name="arrivee"
                       required>
            </div>

            <button type="submit" class="btn-primary">
                Pointer
            </button>

        </form>

        <div class="admin-actions">
            <a href="dashboard.php" class="btn-secondary">
                Voir la liste
            </a>
        </div>

    </div>

</div>

</body>
</html>
