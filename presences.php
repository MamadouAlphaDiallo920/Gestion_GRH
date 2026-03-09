<?php
require_once "database.php";
require_once "auth.php";

$role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

// Date sélectionnée (par défaut aujourd'hui)
$date_filter = $_GET['date'] ?? date('Y-m-d');

// Requête selon rôle
if($role === "EMPLOYE"){

    $stmt = $con->prepare("
        SELECT p.*, u.nom, u.prenom
        FROM Presences p
        JOIN Employes e ON p.employe_id = e.id
        JOIN Users u ON e.user_id = u.id
        WHERE e.user_id = :user_id
        AND p.date = :date
        ORDER BY p.date DESC
    ");
    $stmt->execute([
        ':user_id' => $user_id,
        ':date' => $date_filter
    ]);

}else{

    $stmt = $con->prepare("
        SELECT p.*, u.nom, u.prenom
        FROM Presences p
        JOIN Employes e ON p.employe_id = e.id
        JOIN Users u ON e.user_id = u.id
        WHERE p.date = :date
        ORDER BY p.date DESC
    ");
    $stmt->execute([
        ':date' => $date_filter
    ]);
}

$presences = $stmt->fetchAll();
?>

<!-- Barre actions -->
<div class="top-bar">

    <!-- Bouton pointer -->
    <?php if($role === "ADMIN" || $role === "RH" || $role === "EMPLOYE"): ?>
        <a href="pointer_presence.php" class="btn btn-add">
            + Pointer Présence
        </a>
    <?php endif; ?>

    <!-- Filtre par date -->
    <form method="GET" class="filter-form">
        <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>">
        <button type="submit" class="btn btn-view">Filtrer</button>
    </form>

</div>

<table class="employee-table">
    <thead>
        <tr>
            <?php if($role !== "EMPLOYE"): ?>
                <th>Employé</th>
            <?php endif; ?>
            <th>Date</th>
            <th>Arrivée</th>
            <th>Départ</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

        <?php foreach($presences as $p): ?>
        <tr>

            <?php if($role !== "EMPLOYE"): ?>
                <td><?= htmlspecialchars($p['nom']." ".$p['prenom']) ?></td>
            <?php endif; ?>

            <td><?= htmlspecialchars($p['date']) ?></td>
            <td><?= htmlspecialchars($p['heure_arrivee'] ?? '-') ?></td>
            <td><?= htmlspecialchars($p['heure_depart'] ?? '-') ?></td>

            <td>
                <?php if($p['statut'] === "PRESENT"): ?>
                    <span class="badge approved">PRESENT</span>
                <?php elseif($p['statut'] === "RETARD"): ?>
                    <span class="badge pending">RETARD</span>
                <?php elseif($p['statut'] === "JUSTIFIE"): ?>
                    <span class="badge info">JUSTIFIE</span>
                <?php else: ?>
                    <span class="badge refused">ABSENT</span>
                <?php endif; ?>
            </td>

            <td>

                <!-- EMPLOYE -->
                <?php if($role === "EMPLOYE"): ?>

                    <a href="pointer_arrivee.php?id=<?= $p['id'] ?>" class="btn btn-view">Arriver</a>
                    <a href="pointer_depart.php?id=<?= $p['id'] ?>" class="btn btn-edit">Départ</a>
                    <a href="voir_presence.php?id=<?= $p['id'] ?>" class="btn btn-view">Voir</a>

                <!-- ADMIN / RH -->
                <?php else: ?>

                    <?php if(!isset($p['heure_arrivee'])): ?>
                        <a href="pointer_arrivee.php?id=<?= $p['id'] ?>" class="btn btn-view">Arriver</a>
                    <?php else: ?>
                        <em>Déjà traité</em>
                    <?php endif; ?>
                    
                    <?php if(!isset($p['heure_depart'])): ?>
                        <a href="pointer_depart.php?id=<?= $p['id'] ?>" class="btn btn-edit">Départ</a>
                    <?php else: ?>
                        <em>Déjà traité</em>
                    <?php endif; ?>
    
                    <a href="voir_presence.php?id=<?= $p['id'] ?>" class="btn btn-view">Voir</a>
                    <a href="modifier_presence.php?id=<?= $p['id'] ?>" class="btn btn-edit">Modifier</a>
                    <a href="supprimer_presence.php?id=<?= $p['id'] ?>" class="btn btn-delete">Supprimer</a>

                <?php endif; ?>

            </td>

        </tr>
        <?php endforeach; ?>

    </tbody>
</table>

<script src="dashboard.js"></script>