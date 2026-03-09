<?php

// Inclusion du fichier contenant la fonction login()
require_once 'auth.php';

// Variable pour stocker les erreurs
$error = "";
$success = "";

// Si l'utilisateur est déjà connecté, on le redirige vers le dashboard
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit;
}

// Vérification si le formulaire est soumis
if($_SERVER["REQUEST_METHOD"] === "POST"){

    // Nettoyage de l'email
    $email = trim($_POST['email'] ?? "");

    // Nettoyage du mot de passe
    $password = trim($_POST['mot_de_passe'] ?? "");

    // Vérification des champs
    if(empty($email) || empty($password)){
        $error = "Tous les champs sont obligatoires.";
    } else {

        // Appel de la fonction login
        $result = login($email, $password);

        if($result === true){
            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Connexion échouée !';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/login.css">
</head>
<body>

<div class="page-container">

    <div class="card card-login">

        <h2 class="card-title">Connexion</h2>

        <?php if($error) : ?>
            <div class="alert error">
                <?= $error ?>
            </div>
        <?php endif ?>

        <?php if($success) : ?>
            <div class="alert success">
                <?= $success ?>
            </div>
        <?php endif ?>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="********" required>
            </div>

            <button type="submit" class="btn-primary">
                Se connecter
            </button>

        </form>

        <p class="form-footer">
            Pas encore de compte ? <a href="register.php">Créer un compte</a>
        </p>

    </div>

</div>

</body>
</html>