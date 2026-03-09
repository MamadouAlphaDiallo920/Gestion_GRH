<?php
require_once 'auth.php';

$success = "";
$errors = "";

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $nom = trim($_POST['nom'] ?? "");
    $prenom = trim($_POST['prenom'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $telephone = trim($_POST['telephone'] ?? "");
    $password = trim($_POST['mot_de_passe'] ?? "");
    $password_confirm = trim($_POST['password_confirm'] ?? "");

    if(empty($nom) || empty($email) || empty($password) || empty($password_confirm) || empty($prenom) || empty($telephone)){
        $errors = "Tous les champs sont obligatoires";
    }elseif (strlen($password)<5) {
        $errors = "Mot de passe trop court (minimum 5 caractères)";
    }elseif ($password !== $password_confirm) {
        $errors = "Les mots de passe ne correspondent pas";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors = "Email invalide";
    }else{
        $result = register($nom, $prenom, $email, $telephone, $password, 'ADMIN');
        if($result['success'] === true){
            $_SESSION['success'] = "Inscription réussie !";
            header('Location: dashboard.php');
            exit;
        }else{
            $errors = $result["message"];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>

    <!-- Fichier CSS global -->
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<div class="page-container">

    <div class="card">

        <h2 class="card-title">Créer un compte</h2>

        <?php if($errors) : ?>
            <div class="alert error">
                <?= $errors ?>
            </div>
        <?php endif ?>

        <?php if($success) : ?>
            <div class="alert success">
                <?= $success ?>
            </div>
        <?php endif ?>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Votre nom" required>
            </div>

            <div class="form-group">
                <label>Prenom</label>
                <input type="text" name="prenom" placeholder="Votre prenom" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" placeholder="+224622232425" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="********" required>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirm" placeholder="********" required>
            </div>

            <button type="submit" class="btn-primary">
                S'inscrire
            </button>

        </form>

        <p class="form-footer">
            Déjà un compte ? <a href="login.php">Se connecter</a>
        </p>

    </div>

</div>

</body>
</html>
