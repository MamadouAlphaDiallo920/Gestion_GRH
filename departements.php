<?php
require_once "database.php";
require_once "auth.php";

// Récupération du rôle utilisateur
$role = $_SESSION['user_role'] ?? '';

// Récupération des départements avec le manager
$stmt = $con->prepare("
    SELECT 
        d.id,
        d.nom,
        d.budget,
        e.id AS manager_emp_id,
        u.nom AS manager_nom,
        u.prenom AS manager_prenom
    FROM Departements d
    LEFT JOIN Employes e ON d.manager_id = e.id
    LEFT JOIN Users u ON e.user_id = u.id
    ORDER BY d.nom ASC
");
$stmt->execute();
$departements = $stmt->fetchAll();
?>

<!-- Bouton ajouter (ADMIN uniquement) -->
<?php if($role === "ADMIN"): ?>
<div class="top-bar">
    <a href="create_departement.php" class="btn btn-add">
        + Ajouter Département
    </a>
</div>
<?php endif; ?>

<table class="employee-table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Manager</th>
            <th>Budget</th>
            <?php if($role === "ADMIN" || $role === "RH"): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach($departements as $dep): ?>
        <tr>
            <td><?= htmlspecialchars($dep['nom']) ?></td>

            <td>
                <?php if($dep['manager_nom']): ?>
                    <?= htmlspecialchars($dep['manager_nom']." ".$dep['manager_prenom']) ?>
                <?php else: ?>
                    <em>Non assigné</em>
                <?php endif; ?>
            </td>

            <td><?= number_format($dep['budget'], 0, ',', ' ') ?> FCFA</td>

            <?php if($role === "ADMIN" || $role === "RH"): ?>
            <td>

                <!-- ADMIN : tout -->
                <?php if($role === "ADMIN"): ?>
                    <a href="voir_departement.php?id=<?= $dep['id'] ?>" class="btn btn-view">Voir</a>
                    <a href="modifier_departement.php?id=<?= $dep['id'] ?>" class="btn btn-edit">Modifier</a>
                    <a href="supprimer_departement.php?id=<?= $dep['id'] ?>" class="btn btn-delete">Supprimer</a>
                    <a href="membres_departement.php?id=<?= $dep['id'] ?>" class="btn btn-delete">membres</a>

                <!-- RH : pas de suppression -->
                <?php elseif($role === "RH"): ?>
                    <a href="voir_departement.php?id=<?= $dep['id'] ?>" class="btn btn-view">Voir</a>
                    <a href="modifier_departement.php?id=<?= $dep['id'] ?>" class="btn btn-edit">Modifier</a>
                    <span class="access-denied">Suppression admin</span>
                <?php endif; ?>

            </td>
            <?php endif; ?>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="dashboard.js"></script>