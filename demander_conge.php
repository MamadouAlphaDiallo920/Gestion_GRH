<?php
require_once 'database.php';
require_once 'auth.php';

$errors = [];
$success = '';

$stmt = $con->prepare("SELECT * FROM Employes WHERE user_id=?");
$stmt->execute([$_SESSION['user_id']]);
$employe = $stmt->fetch(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    // demandeur à déterminer
    $type = trim($_POST['type'] ?? "");
    $motif = trim($_POST['motif'] ?? "");
    $debut = trim($_POST['debut'] ?? ""); 
    $fin = trim($_POST['fin'] ?? ""); 
    

    if(empty($motif) || empty($debut) || empty($fin)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $createConge = $con->prepare("INSERT INTO Conges(employe_id, type_conge, debut, fin, motif)VALUES(:employe_id, :type_conge, :debut, :fin, :motif)");
            $createConge->execute([':employe_id'=>$employe['id'], ':type_conge'=>$type, ':debut'=>$debut, ':fin'=>$fin, 'motif'=>$motif]);
            $_SESSION['success'] = "Création effectuée avec succès !";
            header('Location: dashboard.php');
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
    <title>Demander un congé</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Demande d'un congé</h2>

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
                <label>Type</label>
                <select name="type" id="">
                    <option value="ANNUEL">ANNUEL</option>
                    <option value="MALADIE">MALADIE</option>
                    <option value="MATERNITE">MATERNITE</option>
                    <option value="SANS_SOLDE">SANS_SOLDE</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date de début</label>
                <input type="date"
                       name="debut"
                       required>
            </div>

            <div class="form-group">
                <label>Date de fin</label>
                <input type="date"
                       name="fin"
                       required>
            </div>

            <div class="form-group">
                <label>Motif</label>
                <textarea name="motif" required> </textarea>
            </div>

            <button type="submit" class="btn-primary">
                demander le congé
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
