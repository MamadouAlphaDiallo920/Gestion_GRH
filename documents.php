<?php
require_once "database.php";
require_once "auth.php";

// Vérification connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupération session (on ne change rien comme demandé)
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// 🔥 Correction importante : récupérer employe_id via user_id
$stmtEmp = $con->prepare("SELECT id FROM Employes WHERE user_id = ?");
$stmtEmp->execute([$user_id]);
$empData = $stmtEmp->fetch(PDO::FETCH_ASSOC);
$employe_id = $empData['id'] ?? null;

// Gestion filtre date
$date_filter = $_GET['date'] ?? date('Y-m-d');

// Requête selon rôle
if ($user_role === "EMPLOYE") {

    $stmt = $con->prepare("
        SELECT d.*, u.nom, u.prenom
        FROM Document_rh d
        JOIN Employes e ON d.employe_id = e.id
        JOIN Users u ON e.user_id = u.id
        WHERE d.employe_id = :emp_id
        AND DATE(d.created_at) = :date_filter
        AND d.archive = FALSE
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
        AND d.archive = FALSE
        ORDER BY d.created_at DESC
    ");

    $stmt->execute([
        'date_filter' => $date_filter
    ]);
}

$documents = $stmt->fetchAll();
?>

<!-- Barre supérieure -->
<div class="top-bar">

    <?php if ($user_role !== "EMPLOYE"): ?>
        <a href="ajouter_docRH.php" class="btn btn-add">+ Ajouter Document</a>
    <?php endif; ?>

    <!-- 🔥 Nouveau bouton voir archives -->
    <a style="background-color: green; margin-bottom: 5px;" href="documents_archives.php" class="btn btn-secondary">
        📂 Voir documents archivés
    </a>

    <form method="GET" class="filter-form">
        <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>">
        <button type="submit" class="btn btn-filter">Filtrer</button>
    </form>

</div>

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

                <a style="background-color: green;"
                   href="uploads/<?= htmlspecialchars($doc['fichier']) ?>"
                   class="btn btn-download"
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

                    <a style="background-color: orange;"
                       href="archiver_docRH.php?id=<?= $doc['id'] ?>"
                       class="btn btn-archive">
                       Archiver
                    </a>

                <?php else: ?>

                    <span style="color: gray;">Accès admin</span>

                <?php endif; ?>

            </td>

        </tr>
        <?php endforeach; ?>

    </tbody>
</table>

<script src="dashboard.js"></script>