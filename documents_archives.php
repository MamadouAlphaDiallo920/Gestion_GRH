<?php
require_once "database.php";
require_once "auth.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

$stmtEmp = $con->prepare("SELECT id FROM Employes WHERE user_id = ?");
$stmtEmp->execute([$user_id]);
$empData = $stmtEmp->fetch(PDO::FETCH_ASSOC);
$employe_id = $empData['id'] ?? null;

$date_filter = $_GET['date'] ?? date('Y-m-d');

if ($user_role === "EMPLOYE") {

    $stmt = $con->prepare("
        SELECT d.*, u.nom, u.prenom
        FROM Document_rh d
        JOIN Employes e ON d.employe_id = e.id
        JOIN Users u ON e.user_id = u.id
        WHERE d.employe_id = :emp_id
        AND DATE(d.created_at) = :date_filter
        AND d.archive = TRUE
        ORDER BY d.created_at DESC
    ");

    $stmt->execute([
        'emp_id' => $employe_id,
        'date_filter' => $date_filter
    ]);

} else {

    $stmt = $con->prepare("
        SELECT d.*, u.nom, u.prenom
        FROM Document_rh d
        JOIN Employes e ON d.employe_id = e.id
        JOIN Users u ON e.user_id = u.id
        WHERE DATE(d.created_at) = :date_filter
        AND d.archive = TRUE
        ORDER BY d.created_at DESC
    ");

    $stmt->execute([
        'date_filter' => $date_filter
    ]);
}

$documents = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Documents Archivés</title>
    <link rel="stylesheet" href="style/style1.css">
</head>

<body>

<h1>📂 Liste des Documents Archivés</h1>

<div class="top-bar">

    <a href="dashboard.php" class="btn btn-secondary">
        Voir documents actifs
    </a>

    <form method="GET" class="filter-form">
        <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>">
        <button type="submit" class="btn btn-filter">Filtrer</button>
    </form>

</div>

<?php if (count($documents) === 0): ?>
    <div class="no-data">
        Aucun document archivé pour cette date.
    </div>
<?php else: ?>

<table class="employee-table">
    <thead>
        <tr>
            <th>Employé</th>
            <th>Type</th>
            <th>Titre</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach($documents as $doc): ?>
        <tr>
            <td><?= htmlspecialchars($doc['nom']." ".$doc['prenom']) ?></td>
            <td><?= htmlspecialchars($doc['type_document']) ?></td>
            <td><?= htmlspecialchars($doc['titre']) ?></td>
            <td><?= htmlspecialchars(date("d/m/Y H:i", strtotime($doc['created_at']))) ?></td>

            <td>

                <a href="uploads/<?= htmlspecialchars($doc['fichier']) ?>"
                   class="btn"
                   style="background-color: green;"
                   download>
                   Télécharger
                </a>

                <a href="voir_docRH.php?id=<?= $doc['id'] ?>" class="btn btn-view">
                    Voir
                </a>

                <?php if ($user_role !== "EMPLOYE"): ?>

                    <a href="modifier_docRH.php?id=<?= $doc['id'] ?>" class="btn btn-edit">
                        Modifier
                    </a>

                    <a href="supprimer_docRH.php?id=<?= $doc['id'] ?>"
                       class="btn btn-delete"
                       onclick="return confirm('Confirmer la suppression ?')">
                       Supprimer
                    </a>

                    <a style="background-color:chocolate;" href="desarchiver_docRH.php?id=<?= $doc['id'] ?>"
                       class="btn btn-unarchive">
                       Désarchiver
                    </a>

                <?php else: ?>
                    <span style="color: gray;">Accès admin</span>
                <?php endif; ?>

            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>

<?php endif; ?>

<script src="dashboard.js"></script>

</body>
</html>