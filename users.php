<?php
require_once "database.php";
require_once "auth.php";

// Récupération du rôle
$role = $_SESSION['user_role'] ?? '';

// Récupération des employés
$stmt = $con->prepare("SELECT * FROM Users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!-- Bouton ajouter (ADMIN et RH uniquement) -->
<?php if($role === "ADMIN" || $role === "RH"): ?>
<div class="top-bar">
    <a href="ajouter_employe.php" class="btn btn-add">
        + Ajouter Employé
    </a>
</div>
<?php endif; ?>

<table class="employee-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom & Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Role</th>
            <th>Inscrit le</th>
            <?php if($role === "ADMIN" || $role === "RH"): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['nom']." ".$user['prenom']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['telephone']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td><?= htmlspecialchars($user['created_at']) ?></td>

            <?php if($role === "ADMIN" || $role === "RH"): ?>
            <td>

                <!-- ADMIN : tout -->
                <?php if($role === "ADMIN"): ?>
                    <a href="voir_user.php?id=<?= $user['id'] ?>" class="btn btn-view">Voir</a>
                    <a href="modifier_user.php?id=<?= $user['id'] ?>" class="btn btn-edit">Modifier</a>
                    <a href="supprimer_user.php?id=<?= $user['id'] ?>" class="btn btn-delete">Supprimer</a>

                <!-- RH : pas suppression -->
                <?php elseif($role === "RH"): ?>
                    <a href="voir_user.php?id=<?= $user['id'] ?>" class="btn btn-view">Voir</a>
                    <a href="modifier_user.php?id=<?= $user['id'] ?>" class="btn btn-edit">Modifier</a>
                    <span class="access-denied">Suppression admin</span>
                <?php endif; ?>

            </td>
            <?php endif; ?>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="dashboard.js"></script>