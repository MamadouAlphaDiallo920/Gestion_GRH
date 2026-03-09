<?php

// ===============================
// DÉMARRAGE DE LA SESSION
// ===============================
session_start(); // Démarre la session utilisateur

// ===============================
// CONNEXION À LA BASE DE DONNÉES
// ===============================
require_once 'database.php'; // Inclut le fichier de connexion PDO



// ======================================================
// FONCTION D'INSCRIPTION
// ======================================================
function register($nom, $prenom, $email, $telephone, $password, $role = "EMPLOYE"){

    global $con; // Utilisation de la connexion globale PDO

    // Vérification email existant
    $stmtEmail = $con->prepare("SELECT id FROM Users WHERE email = :email");
    $stmtEmail->execute([':email' => $email]);

    if($stmtEmail->fetch()){
        return [
            "success" => false,
            "message" => "Cet email existe déjà"
        ];
    }

    // Vérification téléphone existant
    $stmtTel = $con->prepare("SELECT id FROM Users WHERE telephone = :telephone");
    $stmtTel->execute([':telephone' => $telephone]);

    if($stmtTel->fetch()){
        return [
            "success" => false,
            "message" => "Ce numéro de téléphone existe déjà"
        ];
    }

    // Hash sécurisé du mot de passe
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try{

        // Insertion utilisateur
        $insert = $con->prepare("
            INSERT INTO Users(nom, prenom, email, telephone, mot_de_passe, role)
            VALUES(:nom, :prenom, :email, :telephone, :mot_de_passe, :role)
        ");

        $insert->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':telephone' => $telephone,
            ':mot_de_passe' => $passwordHash,
            ':role' => $role
        ]);

        return [
            "success" => true,
            "message" => "Inscription réussie"
        ];

    } catch(PDOException $e){

        return [
            "success" => false,
            "message" => "Erreur lors de l'inscription"
        ];
    }
}



// ======================================================
// FONCTION DE CONNEXION (ADAPTÉE AU NOUVEAU LOGIN.PHP)
// ======================================================
function login($email, $password){

    global $con;

    // Recherche utilisateur par email
    $stmt = $con->prepare("SELECT * FROM Users WHERE email = :email");
    $stmt->execute([':email' => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification existence utilisateur
    if(!$user){
        return [
            "success" => false,
            "message" => "Email ou mot de passe incorrect"
        ];
    }

    // Vérification mot de passe
    if(!password_verify($password, $user['mot_de_passe'])){
        return [
            "success" => false,
            "message" => "Email ou mot de passe incorrect"
        ];
    }

    // ===============================
    // CRÉATION DE LA SESSION
    // ===============================
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];

    return true;
}



// ======================================================
// DÉCONNEXION
// ======================================================
function logout(){

    // Vide toutes les variables de session
    $_SESSION = [];

    // Détruit la session
    session_destroy();
}



// ======================================================
// VÉRIFICATION AUTHENTIFICATION
// ======================================================
function is_authenticated(){
    return isset($_SESSION['user_id']);
}



// ======================================================
// VÉRIFICATION ADMIN
// ======================================================
function is_admin(){
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === "ADMIN";
}



// ======================================================
// OBLIGATION DE CONNEXION
// ======================================================
function require_login(){
    if(!is_authenticated()){
        header('Location: login.php');
        exit;
    }
}



// ======================================================
// OBLIGATION ADMIN
// ======================================================
function require_admin(){
    if(!is_admin()){
        header('Location: login.php');
        exit;
    }
}

?>