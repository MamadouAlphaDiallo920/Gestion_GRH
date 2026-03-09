<?php
require_once 'database.php';
require_once 'auth.php';

$errors = [];
$success = "";

// récupération des département pour les utiliser dans les options de selection au niveau du choix du département
$stmt = $con->prepare("SELECT * FROM Departements ORDER BY id DESC");
$stmt->execute();
$listeDepartements = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $nom = trim($_POST['nom'] ?? "");
    $prenom = trim($_POST['prenom'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $role = trim($_POST['role'] ?? "");
    $password = trim($_POST['mot_de_passe'] ?? "");
    $password_confirm = trim($_POST['password_confirm'] ?? "");
    $telephone = trim($_POST['telephone'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $poste = trim($_POST['poste'] ?? '');
    $departement = trim($_POST['departement'] ?? '');
    $salaire = trim($_POST['salaire'] ?? '');
    $type_contrat = trim($_POST['type_contrat'] ?? '');
    $statut = trim($_POST['statut'] ?? '');

    $stmt = $con->prepare("SELECT * FROM Employes WHERE matricule=?");
    $stmt->execute([$matricule]);
    if($stmt->fetch()){
        $errors[] = "Ce matricule existe déjà !";
    }

    if(empty($nom) || empty($email) || empty($password) || empty($password_confirm) || empty($prenom) || empty($matricule) || empty($poste) || empty($salaire) || empty($departement)){
        $errors[] = "Tous les champs sont obligatoires";
    }elseif (strlen($password)<5) {
        $errors[] = "Mot de passe trop court (minimum 5 caractères)";
    }elseif ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }else{
        if(empty($errors)){
            $result = register($nom, $prenom, $email, $telephone, $password, $role);
            if($result['success'] === true){
                $stmt = $con->prepare("SELECT * FROM Users WHERE email=:email");
                $stmt->execute([':email'=>$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $createEmploye = $con->prepare("INSERT INTO Employes(user_id, matricule, poste, departement, salaire, type_contrat, statut)VALUES(:user_id, :matricule, :poste, :departement, :salaire, :type_contrat, :statut)");
                $createEmploye->execute([':user_id'=>$user['id'], ':matricule'=>$matricule, ':poste'=>$poste, ':departement'=>$departement, ':salaire'=>$salaire, ':type_contrat'=>$type_contrat, ':statut'=>$statut]);
                $_SESSION['success'] = "Inscription effectuée avec succès !";
                header('Location: dashboard.php');
                exit;
            }else{
                $errors[] = $result['message'];
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle employé</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">

    <div class="card card-admin">

        <h2 class="card-title">Inscrire un employe</h2>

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
            <h2 class="center">Information de connexion</h2>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" required>
            </div>

            <div class="form-group">
                <label>Prenom</label>
                <input type="text"
                       name="prenom"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text"
                       name="telephone"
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
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="********" required>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirm" placeholder="********" required>
            </div>

            <div class="barre-separation"></div>
            <h2 class="center">Information RH</h2>

            <div class="form-group">
                <label>Matricule</label>
                <input type="text" name="matricule" required>
            </div>

            <div class="form-group">
                <label>Poste</label>
                <input type="text" name="poste" required>
            </div>

            <div class="form-group">
                <label>Département</label>
                <select name="departement" id="">
                    <?php foreach($listeDepartements as $departement):  ?>
                        <option value=<?= $departement['id'] ?>>
                            <?= $departement['nom'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Salaire</label>
                <input type="text" name="salaire" required>
            </div>

            <div class="form-group">
                <label>Type de contrat</label>
                <select name="type_contrat" id="">
                    <option value="CDI">CDI</option>
                    <option value="CDD">CDD</option>
                    <option value="STAGE">STAGE</option>
                </select>
            </div>

            <div class="form-group">
                <label>Statut</label>
                <select name="statut" id="">
                    <option value="ACTIF">ACTIF</option>
                    <option value="CONGE">CONGE</option>
                    <option value="DEMISSIONNAIRE">DEMISSIONNAIRE</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">
                Inscrire l'employé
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
