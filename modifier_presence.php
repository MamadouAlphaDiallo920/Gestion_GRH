<?php
require_once 'database.php';
require_once 'auth.php';

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération de l'employé
$stmt = $con->prepare("SELECT * FROM Presences WHERE id=?");
$stmt->execute([$id]);
$presence = $stmt->fetch(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $date = trim($_POST['date'] ?? "");
    $arrivee = trim($_POST['arrivee'] ?? ""); // à convertir
    $depart = trim($_POST['depart'] ?? ""); // à convertir
    $statut = trim($_POST['statut'] ?? "");

    if(empty($date) || empty($arrivee) || empty($depart)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $update = $con->prepare("UPDATE Presences SET date=:date, heure_arrivee=:heure_arrivee, heure_depart=:heure_depart, statut=:statut WHERE id=:id");
            $update->execute([
                ':date'=>$date,
                ':heure_arrivee'=>$arrivee,
                ':heure_depart'=>$depart,
                ':statut'=>$statut,
                ':id'=>$id,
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
    <title>Modifier Les infos de la présence</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/modifier.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Modifier la présence</h2>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Date</label>
                <input type="date"
                       name="date"
                       value="<?= htmlspecialchars($presence['date']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Heure d'arrivée</label>
                <input type="time"
                       name="arrivee"
                       value="<?= htmlspecialchars($presence['heure_arrivee']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Heure de départ</label>
                <input type="time" name="depart"
                    value="<?= htmlspecialchars($presence['heure_depart']) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Statut</label>
                <select name="statut" id="">
                    <option value="PRESENT">PRESENT</option>
                    <option value="ABSENT">ABSENT</option>
                    <option value="RETARD">RETARD</option>
                    <option value="JUSTIFIE">JUSTIFIE</option>
                </select>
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
