<?php
require_once 'database.php';
require_once 'auth.php';

$errors = [];
$success = '';

// récupération des employés pour les utiliser dans les options de selection au niveau du choix du manager
$stmt = $con->prepare("SELECT * FROM Employes ORDER BY id DESC");
$stmt->execute();
$listeEmployes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $nom = trim($_POST['nom'] ?? "");
    $budget = trim($_POST['budget'] ?? "");
    $responsable = trim($_POST['responsable'] ?? "");

    if(empty($nom) || empty($budget)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $createDepartement = $con->prepare("INSERT INTO Departements(nom, manager_id, budget)VALUES(:nom, :manager_id, :budget)");
            $createDepartement->execute([':nom'=>$nom, ':manager_id'=>$responsable, ':budget'=>$budget]);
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
    <title>Nouveau département</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Création d'un département</h2>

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
                <label>Nom</label>
                <input type="text" name="nom" required>
            </div>

            <div class="form-group">
                <label>Chef du département</label>
                <select name="responsable" id="">
                    <?php foreach($listeEmployes as $employe):  ?>
                        <?php
                            $st = $con->prepare('SELECT * FROM Users WHERE id=?');
                            $st->execute([$employe['user_id']]);
                            $user = $st->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <option value=<?= $employe['id'] ?>>
                            <?= $user['prenom']?> <?= $user['nom'] ?> <?= $employe['matricule'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Budget</label>
                <input type="text"
                       name="budget"
                       required>
            </div>

            <button type="submit" class="btn-primary">
                Créer le département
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
