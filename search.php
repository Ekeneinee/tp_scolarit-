<?php
require 'connexion.php';
    if(!empty($_GET['key'])){
        $find= $_GET['key'];
        $req= $pdo->query("SELECT * FROM etudiants WHERE  Nom LIKE '%$find%' OR Prenom LIKE '%$find%'");
        $e= $req->fetchAll();
        echo json_encode($e);
    }
?>