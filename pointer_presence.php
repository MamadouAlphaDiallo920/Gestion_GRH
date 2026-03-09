<?php
require_once 'database.php';
require_once 'auth.php';

// ==================================================
require_once "database.php";
require_once "auth.php";

$user_id = $_SESSION['user_id'];
$date = date('Y-m-d');

// Récupérer employe_id
$stmt = $con->prepare("SELECT id FROM Employes WHERE user_id = ?");
$stmt->execute([$user_id]);
$employe = $stmt->fetch();

if(!$employe){
    die("Employé introuvable");
}

$employe_id = $employe['id'];

// Vérifier si déjà pointé
$check = $con->prepare("SELECT id FROM Presences WHERE employe_id=? AND date=?");
$check->execute([$employe_id, $date]);

if($check->fetch()){
    die("⚠️ Vous avez déjà pointé aujourd'hui !");
}

// Insérer présence
$stmt = $con->prepare("
    INSERT INTO Presences (employe_id, date, statut)
    VALUES (?, ?, 'ABSENT')
");
$stmt->execute([$employe_id, $date]);

header("Location: dashboard.php");
exit;
//========================================================================

$errors = [];
$success = '';

// récupération des employés pour les utiliser dans les options de selection au niveau du choix du manager
$stmt = $con->prepare("SELECT * FROM Employes ORDER BY id DESC");
$stmt->execute();
$listeEmployes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $employe_id = trim($_POST['employe'] ?? "");
    $date = trim($_POST['date'] ?? "");
    $arrivee = trim($_POST['arrivee'] ?? ""); // à convertir
    $depart = trim($_POST['depart'] ?? ""); // à convertir
    $statut = trim($_POST['statut'] ?? "");

    if(empty($nom) || empty($budget)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $createDepartement = $con->prepare("INSERT INTO Presences(employe_id, date, arrivee, depart, statut)VALUES(:employe_id, :date, :arrivee, :depart, statut)");
            $createDepartement->execute([':employe_id'=>$employe_id, ':date'=>$date, ':arrivee'=>$arrivee, ':depart'=>$depart, ':statut'=>$statut]);
            $_SESSION['success'] = "Pointage effectuée avec succès !";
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
    <title>Nouveau pointage</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Pointage d'une présence</h2>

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
                <label>Employé</label>
                <select name="employe" id="">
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
                       required>
            </div>

            <div class="form-group">
                <label>Heure de départ</label>
                <input type="time" name="depart">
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
                Pointer la présence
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
