<?php
// Inclusion de la connexion base de données
require_once "database.php";
require_once "auth.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirection si non connecté
    exit();
}

// Récupération du rôle utilisateur
$user_role = $_SESSION['user_role'];

// Vérification si un id de département est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Département invalide.");
}

// Sécurisation de l'id
$departement_id = intval($_GET['id']);

// Récupération des informations du département
$stmtDept = $con->prepare("
    SELECT d.*, u.nom AS manager_nom, u.prenom AS manager_prenom
    FROM Departements d
    LEFT JOIN Employes e ON d.manager_id = e.id
    LEFT JOIN Users u ON e.user_id = u.id
    WHERE d.id = ?
");
$stmtDept->execute([$departement_id]);
$departement = $stmtDept->fetch(PDO::FETCH_ASSOC);

// Vérification si département existe
if (!$departement) {
    die("Département introuvable.");
}

// Si EMPLOYE → vérifier qu’il appartient à ce département
if ($user_role === "EMPLOYE") {

    // Récupération de l'employé connecté
    $stmtEmp = $con->prepare("SELECT * FROM Employes WHERE user_id = ?");
    $stmtEmp->execute([$_SESSION['user_id']]);
    $employeConnecte = $stmtEmp->fetch(PDO::FETCH_ASSOC);

    // Si l'employé n'appartient pas au département → accès refusé
    if ($employeConnecte['departement'] != $departement_id) {
        die("Accès refusé.");
    }
}

// Récupération des employés du département
$stmt = $con->prepare("
    SELECT e.*, u.nom, u.prenom, u.email
    FROM Employes e
    JOIN Users u ON e.user_id = u.id
    WHERE e.departement = ?
    ORDER BY u.nom ASC
");
$stmt->execute([$departement_id]);
$employes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Membres du département</title>
    <link rel="stylesheet" href="style/style1.css">
</head>
<body>

<div class="page-container">

    <div class="card">

        <!-- Titre -->
        <h2>
            Membres du département : 
            <?= htmlspecialchars($departement['nom']) ?>
        </h2>

        <!-- Infos budget et manager -->
        <p>
            <strong>Budget :</strong> <?= htmlspecialchars($departement['budget']) ?> €
        </p>

        <p>
            <strong>Manager :</strong> 
            <?= $departement['manager_nom'] 
                ? htmlspecialchars($departement['manager_nom']." ".$departement['manager_prenom'])
                : "Non défini"; ?>
        </p>

        <hr>

        <!-- Table employés -->
        <table class="employee-table">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Poste</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($employes) > 0): ?>
                    <?php foreach($employes as $emp): ?>
                        <tr>
                            <td><?= htmlspecialchars($emp['matricule']) ?></td>
                            <td><?= htmlspecialchars($emp['nom']." ".$emp['prenom']) ?></td>
                            <td><?= htmlspecialchars($emp['email']) ?></td>
                            <td><?= htmlspecialchars($emp['poste']) ?></td>
                            <td><?= htmlspecialchars($emp['statut']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Aucun employé dans ce département
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <br>

        <!-- Bouton retour -->
        <a href="dashboard.php" class="btn btn-secondary">
            ← Retour aux départements
        </a>

    </div>

</div>

</body>
</html>