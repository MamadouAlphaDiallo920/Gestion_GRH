<?php
require_once "database.php";
require_once "auth.php";

// Récupération du rôle utilisateur
$role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

// Requête pour récupérer les congés
$stmt = $con->prepare("
    SELECT 
        c.id,
        c.type_conge,
        c.debut,
        c.fin,
        c.motif,
        c.statut,
        c.request_date,
        u.nom,
        u.prenom,
        v.nom AS valideur_nom,
        v.prenom AS valideur_prenom
    FROM Conges c
    JOIN Employes e ON c.employe_id = e.id
    JOIN Users u ON e.user_id = u.id
    LEFT JOIN Users v ON c.valideur_id = v.id
    ORDER BY c.request_date DESC
");
$stmt->execute();
$conges = $stmt->fetchAll();
?>

<!-- Bouton demander congé (visible seulement EMPLOYE) -->
<?php if($role === "EMPLOYE"): ?>
<div class="top-bar">
    <a href="demander_conge.php" class="btn btn-add">
        + Demander un congé
    </a>
</div>
<?php endif; ?>

<table class="employee-table">
    <thead>
        <tr>
            <th>Employé</th>
            <th>Type</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Demandé le</th>
            <th>Validé par</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($conges as $conge): ?>
        <tr>
            <td><?= htmlspecialchars($conge['nom']." ".$conge['prenom']) ?></td>

            <td><?= htmlspecialchars($conge['type_conge']) ?></td>

            <td><?= htmlspecialchars($conge['debut']) ?></td>

            <td><?= htmlspecialchars($conge['fin']) ?></td>

            <td><?= htmlspecialchars($conge['motif']) ?></td>

            <td>
                <?php if($conge['statut'] === "EN_ATTENTE"): ?>
                    <span class="badge pending">EN ATTENTE</span>
                <?php elseif($conge['statut'] === "APPROUVE"): ?>
                    <span class="badge approved">APPROUVÉ</span>
                <?php else: ?>
                    <span class="badge refused">REFUSÉ</span>
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($conge['request_date']) ?></td>

            <td>
                <?php if($conge['valideur_nom']): ?>
                    <?= htmlspecialchars($conge['valideur_nom']." ".$conge['valideur_prenom']) ?>
                <?php else: ?>
                    ---
                <?php endif; ?>
            </td>

            <td>
                <?php if($role === "ADMIN" || $role === "RH"): ?>
                    
                    <?php if($conge['statut'] === "EN_ATTENTE"): ?>
                        <a href="approuver_conge.php?id=<?= $conge['id'] ?>" class="btn btn-view">
                            Approuver
                        </a>
                        <a href="refuser_conge.php?id=<?= $conge['id'] ?>" class="btn btn-delete">
                            Refuser
                        </a>
                    <?php else: ?>
                        <em>Déjà traité</em>
                    <?php endif; ?>

                <?php else: ?>
                    <span class="access-denied">Accès admin</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="dashboard.js"></script>