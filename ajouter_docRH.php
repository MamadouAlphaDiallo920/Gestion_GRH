<?php

// Connexion base
require_once 'database.php';
require_once 'auth.php';

// Vérification rôle (ADMIN ou RH uniquement)
if (!in_array($_SESSION['user_role'], ['ADMIN', 'RH'])) {
    die("Accès refusé.");
}

$errors = [];

// Récupération des employés avec jointure Users (UNE SEULE REQUÊTE OPTIMISÉE)
$stmt = $con->prepare("
    SELECT e.id, e.matricule, u.nom, u.prenom
    FROM Employes e
    JOIN Users u ON e.user_id = u.id
    ORDER BY u.nom ASC
");
$stmt->execute();
$listeEmployes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement formulaire
if ($_SERVER["REQUEST_METHOD"] === 'POST') {

    // Nettoyage données
    $employe_id = trim($_POST['employe'] ?? "");
    $type_document = trim($_POST['type'] ?? "");
    $titre = trim($_POST['titre'] ?? "");

    // Vérification champs
    if (empty($employe_id) || empty($type_document) || empty($titre)) {
        $errors[] = "Tous les champs sont obligatoires.";
    }

    // Gestion upload fichier
    if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== 0) {
        $errors[] = "Le fichier est obligatoire.";
    }

    // Si pas d’erreurs
    if (empty($errors)) {

        // Dossier upload
        $uploadDir = "uploads/";

        // Création dossier si inexistant
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Nom unique fichier
        $fileName = time() . "_" . basename($_FILES['fichier']['name']);

        // Chemin final
        $filePath = $uploadDir . $fileName;

        // Déplacement fichier
        move_uploaded_file($_FILES['fichier']['tmp_name'], $filePath);

        // Insertion base
        $createDocumentRH = $con->prepare("
            INSERT INTO Document_rh(employe_id, type_document, titre, fichier, created_at)
            VALUES(:employe_id, :type_document, :titre, :fichier, NOW())
        ");

        $createDocumentRH->execute([
            ':employe_id' => $employe_id,
            ':type_document' => $type_document,
            ':titre' => $titre,
            ':fichier' => $fileName
        ]);

        $_SESSION['success'] = "Document RH créé avec succès.";
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau document RH</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/ajout.css">
</head>
<body>

<div class="page-container">
    <div class="card card-admin">

        <h2>Création d'un document RH</h2>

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
                    <option value="">-- Choisir --</option>
                    <option value="CONTRAT">CONTRAT</option>
                    <option value="FICHE">FICHE</option>
                    <option value="PAIE">PAIE</option>
                    <option value="ATTESTATION">ATTESTATION</option>
                </select>
            </div>

            <div class="form-group">
                <label>Employé</label>
                <select name="employe" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach($listeEmployes as $emp): ?>
                        <option value="<?= $emp['id'] ?>">
                            <?= htmlspecialchars($emp['prenom']." ".$emp['nom']." - ".$emp['matricule']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="titre" required>
            </div>

            <div class="form-group">
                <label>Fichier</label>
                <input type="file" name="fichier" accept=".pdf,.doc,.docx" required>
            </div>

            <button type="submit" class="btn-primary">
                Créer le document
            </button>

        </form>

        <br>

        <a href=" dashboard.php" class="btn-secondary">
            ← Retour
        </a>

    </div>
</div>

</body>
</html>