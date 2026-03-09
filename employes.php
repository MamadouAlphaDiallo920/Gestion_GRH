<?php
// Inclusion de la connexion base
require_once "database.php"; // Ajuste le chemin selon ton arborescence

// Récupération des employés avec jointure sur user
$stmt = $con->prepare("
    SELECT e.id, e.matricule, e.poste, e.departement, e.statut, u.nom, u.prenom, u.email
    FROM Employes e
    JOIN Users u ON e.user_id = u.id
    ORDER BY u.nom ASC
");
$stmt->execute();
$employes = $stmt->fetchAll();
?>

<!-- Bouton ajouter avant la table -->
<div class="top-bar">
    <a href="ajouter_employe.php" class="btn btn-add" >+ Ajouter Employé</a>
</div>

<!-- Table liste employés -->
<table class="employee-table">
    <thead>
        <tr>
            <th>Matricule</th>
            <th>Nom & Prénom</th>
            <th>Email</th>
            <th>Poste</th>
            <th>Département</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($employes as $emp): ?>
        <tr>
            <td><?= htmlspecialchars($emp['matricule']) ?></td>
            <td><?= htmlspecialchars($emp['nom']." ".$emp['prenom']) ?></td>
            <td><?= htmlspecialchars($emp['email']) ?></td>
            <td><?= htmlspecialchars($emp['poste']) ?></td>
            <td><?= htmlspecialchars($emp['departement']) ?></td>
            <td><?= htmlspecialchars($emp['statut']) ?></td>
            <td>
                <a href="voir_employe.php?id=<?= $emp['id'] ?>" class="btn btn-view">Voir</a>
                <a href="modifier_employe.php?id=<?= $emp['id'] ?>" class="btn btn-edit">Modifier</a>
                <a href="supprimer_employe.php?id=<?= $emp['id'] ?>" class="btn btn-delete">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="dashboard.js"></script>