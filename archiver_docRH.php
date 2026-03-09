<?php

// Connexion base
require_once 'database.php';
require_once 'auth.php';

// Vérification connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Vérification rôle (seuls ADMIN et RH peuvent archiver)
if (!in_array($_SESSION['user_role'], ['ADMIN', 'RH'])) {
    die("Accès refusé.");
}

// Vérification présence ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

// Sécurisation ID
$id = intval($_GET['id']);

// Vérification existence document
$stmt = $con->prepare("SELECT id FROM Document_rh WHERE id = ?");
$stmt->execute([$id]);
$document = $stmt->fetch(PDO::FETCH_ASSOC);

// Si document inexistant
if (!$document) {
    die("Document introuvable.");
}

// Mise à jour statut archive
$archive = $con->prepare("
    UPDATE Document_rh
    SET archive = TRUE
    WHERE id = :id
");

$archive->execute([
    ':id' => $id
]);

// Message succès
$_SESSION['success'] = "Document archivé avec succès.";

// Redirection
header("Location: dashboard.php");
exit;