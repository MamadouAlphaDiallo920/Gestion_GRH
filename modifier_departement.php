<?php
require_once 'database.php';
require_once 'auth.php';

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération de l'employé
$stmt = $con->prepare("SELECT * FROM Departements WHERE id=?");
$stmt->execute([$id]);
$departement = $stmt->fetch(PDO::FETCH_ASSOC);

// récupération des employés pour les utiliser dans les options de selection au niveau du choix du manager
$stmt = $con->prepare("SELECT * FROM Employes ORDER BY id DESC");
$stmt->execute();
$listeEmployes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $nom = trim($_POST['nom'] ?? '');
    $responsable = trim($_POST['responsable'] ?? '');
    $budget = trim($_POST['budget'] ?? '');

    if(empty($nom) || empty($budget)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $update = $con->prepare("UPDATE Departements SET nom=:nom, manager_id=:manager_id, budget=:budget WHERE id=:id");
            $update->execute([
                ':nom'=>$nom,
                ':manager_id'=>$responsable,
                ':budget'=>$budget,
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
    <title>Modifier Les infos d'un employé</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/modifier.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Modifier le département</h2>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Nom</label>
                <input type="text"
                       name="nom"
                       value="<?= htmlspecialchars($departement['nom']) ?>"
                       required>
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
                       value="<?= htmlspecialchars($departement['budget']) ?>"
                       required>
            </div>

            <button type="submit" class="btn-primary">
                Enregistrer les modifications
            </button>

        </form>

        <div class="admin-actions">
            <a href="dashboard.php" class="btn-secondary retour">
                Retour à la liste
            </a>
        </div>

    </div>

</div>

</body>
</html>
