<?php
require_once 'database.php';
require_once 'auth.php';

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération de l'employé
$stmt = $con->prepare("SELECT * FROM Conges WHERE id=?");
$stmt->execute([$id]);
$conge = $stmt->fetch(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $type = trim($_POST['type'] ?? "");
    $motif = trim($_POST['motif'] ?? "");
    $debut = trim($_POST['debut'] ?? ""); // à convertir
    $fin = trim($_POST['fin'] ?? ""); // à convertir

    if(empty($motif) || empty($debut) || empty($fin)){
        $errors[] = "Tous les champs sont obligatoires";
    }else{
        if(empty($errors)){
            $update = $con->prepare("UPDATE Conges SET type_conge=:type_conge, motif=:motif, debut=:debut, fin=:fin WHERE id=:id");
            $update->execute([
                ':type_conge'=>$type,
                ':motif'=>$motif,
                ':debut'=>$debut,
                ':fin'=>$fin,
                ':id'=>$id,
            ]);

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
    <title>Modifier Les infos d'un congé</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/modifier.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Modifier le congé</h2>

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
                <input type="text"
                       name="debut"
                       value="<?= htmlspecialchars($conge['debut']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Date de fin</label>
                <input type="text"
                       name="fin"
                       value="<?= htmlspecialchars($conge['fin']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Motif</label>
                <textarea name="motif"
                    value="<?= htmlspecialchars($conge['motif']) ?>"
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
