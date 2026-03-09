<?php
require_once 'database.php';
$id = $_GET['id'];
$delete1 = $con->prepare("DELETE FROM Employes WHERE user_id=?");
$delete = $con->prepare("DELETE FROM Users WHERE id=?");
$delete1->execute([$id]);
$delete->execute([$id]);
header('Location:dashboard.php');

?>