<?php
require_once 'database.php';
$id = $_GET['id'];
$approuver = $con->prepare("UPDATE Conges SET statut=:statut WHERE id=:id");
$approuver->execute([':statut'=>'REFUSE', ':id'=>$id]);
header('Location: dashboard.php');
?>