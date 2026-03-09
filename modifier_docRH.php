<?php

// Connexion base
require_once 'database.php';
require_once 'auth.php';

// Vérification rôle
if (!in_array($_SESSION['user_role'], ['ADMIN', 'RH'])) {
    die("Accès refusé.");
}

// Vérification ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

// Sécurisation ID
$id = intval($_GET['id']);

$errors = [];

// Récupération document
$stmt = $con->prepare("SELECT * FROM Document_rh WHERE id = ?");
$stmt->execute([$id]);
$document = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérification existence
if (!$document) {
    die("Document introuvable.");
}

// Récupération liste employés (requête optimisée)
$stmtEmp = $con->prepare("
    SELECT e.id, e.matricule, u.nom, u.prenom
    FROM Employes e
    JOIN Users u ON e.user_id = u.id
    ORDER BY u.nom ASC
");
$stmtEmp->execute();
$listeEmployes = $stmtEmp->fetchAll(PDO::FETCH_ASSOC);

// Traitement formulaire
if ($_SERVER["REQUEST_METHOD"] === 'POST') {

    $employe_id = trim($_POST['employe'] ?? "");
    $type_document = trim($_POST['type'] ?? "");
    $titre = trim($_POST['titre'] ?? "");

    if (empty($employe_id) || empty($type_document) || empty($titre)) {
        $errors[] = "Tous les champs sont obligatoires.";
    }

    // Gestion fichier (optionnel)
    $fileName = $document['fichier']; // garder ancien fichier

    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === 0) {

        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = time() . "_" . basename($_FILES['fichier']['name']);
        $filePath = $uploadDir . $newFileName;

        move_uploaded_file($_FILES['fichier']['tmp_name'], $filePath);

        $fileName = $newFileName; // remplacer
    }

    if (empty($errors)) {

        $update = $con->prepare("
            UPDATE Document_rh 
            SET employe_id = :employe_id,
                type_document = :type_document,
                titre = :titre,
                fichier = :fichier
            WHERE id = :id
        ");

        $update->execute([
            ':employe_id' => $employe_id,
            ':type_document' => $type_document,
            ':titre' => $titre,
            ':fichier' => $fileName,
            ':id' => $id
        ]);

        $_SESSION['success'] = "Document modifié avec succès.";
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modification document RH</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">
    <div class="card card-admin">

        <h2>Modification d'un document RH</h2>

        <!-- Erreurs -->
        <?php if(!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form">

            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    <?php
                    $types = ['CONTRAT','FICHE','PAIE','ATTESTATION'];
                    foreach($types as $type):
                    ?>
                        <option value="<?= $type ?>" 
                            <?= $document['type_document'] === $type ? 'selected' : '' ?>>
                            <?= $type ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Employé</label>
                <select name="employe" required>
                    <?php foreach($listeEmployes as $emp): ?>
                        <option value="<?= $emp['id'] ?>"
                            <?= $document['employe_id'] == $emp['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($emp['prenom']." ".$emp['nom']." - ".$emp['matricule']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Titre</label>
                <input type="text"
                       name="titre"
                       value="<?= htmlspecialchars($document['titre']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Fichier actuel :</label>
                <p><?= htmlspecialchars($document['fichier']) ?></p>
            </div>

            <div class="form-group">
                <label>Nouveau fichier (optionnel)</label>
                <input type="file" name="fichier" accept=".pdf,.doc,.docx">
            </div>

            <button type="submit" class="btn-primary">
                Enregistrer les modifications
            </button>

        </form>

        <br>

        <a href="documents.php" class="btn-secondary">
            ← Retour
        </a>

    </div>
</div>

</body>
</html>