<?php

try {
    // CONNEXION A LA BASE DE DONNEES BLOG_DB

    $con = new PDO('mysql:host=localhost; dbname=grh_db;', 'root', '');
    // AFFICHER LES ERREURS
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // RESULTAT EN TABLEAU ASSOCIATIF
    $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    //throw $th;
    die('Connexion échouée '.$e);
}

?>