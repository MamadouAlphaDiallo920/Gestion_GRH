<?php
require_once 'database.php';
require_once 'auth.php';

$id = $_GET['id'] ?? null;

if(!$id){
    header('Location: dashboard.php');
    exit;
}

// Récupération de User associé à l'employe
$stmt = $con->prepare("SELECT * FROM Users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $old_password = trim($_POST['old_password'] ?? '');

    if(empty($nom) || empty($email) || empty($new_password) || empty($telephone) || empty($old_password) || empty($prenom)){
        $errors[] = "Tous les champs sont obligatoires";
    }

    // Si le mot de passe est correct
    if(!password_verify($old_password, $user['mot_de_passe'])){
        return "Ce n'est pas le bon ancien mot de passe";
    }

    // Hacher le mot de passe
    $passwordHash = password_hash($new_password, PASSWORD_DEFAULT);

    if(empty($errors)){
        $update = $con->prepare("UPDATE Users SET nom=:nom, prenom=:prenom, email=:email, telephone=:telephone, mot_de_passe=:mot_de_passe, role=:role WHERE id=:id");
        $update->execute([
            ':nom'=>$nom,
            ':prenom'=>$prenom,
            ':telephone'=>$telephone,
            ':email'=>$email,
            ':mot_de_passe'=>$passwordHash,
            ':role'=>$role,
            ':id'=>$user['id']
        ]);
        header('Location: dashboard.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Les infos d'un utilisateur</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/modifier.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Modifier les infos User</h2>

        <form action="" method="POST" class="form">

            <div class="form-group">
                <label>Nom</label>
                <input type="text"
                       name="nom"
                       value="<?= htmlspecialchars($user['nom']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Prenom</label>
                <input type="text"
                       name="prenom"
                       value="<?= htmlspecialchars($user['prenom']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="<?= htmlspecialchars($user['email']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text"
                       name="telephone"
                       value="<?= htmlspecialchars($user['telephone']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" id="">
                    <option value="ADMIN">ADMIN</option>
                    <option value="EMPLOYE">EMPLOYE</option>
                    <option value="RH">RH</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ancien mot de passe</label>
                <input type="password"
                       name="old_password"
                       required>
            </div>

            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <input type="password"
                       name="new_password"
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
