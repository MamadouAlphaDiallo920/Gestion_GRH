<?php
require_once "database.php";
require_once "auth.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['user_role'];

// 🔒 Seuls ADMIN et RH peuvent désarchiver
if ($user_role === "EMPLOYE") {
    header("Location: dashboard.php?error=acces_refuse");
    exit();
}

// Vérification ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php?error=id_invalide");
    exit();
}

$document_id = (int) $_GET['id'];

// Vérifier que le document existe
$stmt = $con->prepare("SELECT id FROM Document_rh WHERE id = ?");
$stmt->execute([$document_id]);

if ($stmt->rowCount() === 0) {
    header("Location: dashbord.php?error=document_introuvable");
    exit();
}

// 🔄 Désarchivage
$stmt = $con->prepare("UPDATE Document_rh SET archive = FALSE WHERE id = ?");
$stmt->execute([$document_id]);

header("Location: dashboard.php?success=desarchive");
exit();