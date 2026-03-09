<?php
require_once 'database.php';
$id = $_GET['id'];
$delete = $con->prepare("DELETE FROM Conges WHERE id=?");
$delete->execute([$id]);
header('Location:dashboard.php');
?>