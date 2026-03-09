<?php
require_once 'database.php';
$id = $_GET['id'];
$approuver = $con->prepare("UPDATE Conges SET statut=:statut, valideur_id=:valideur_id WHERE id=:id");
$approuver->execute([':statut'=>'APPROUVE', ':valideur_id'=>$_SESSION['user_id'], ':id'=>$id]);
header('Location: dashboard.php');
?>