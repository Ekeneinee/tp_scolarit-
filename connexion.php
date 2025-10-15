<?php
        define('BDD','tp_scolarité');
        define('HOST','localhost');
        define('USERNAME','root');
        define('PASSWORD','');
    try{
        $pdo= new PDO("mysql:host=".HOST.";dbname=".BDD,USERNAME,PASSWORD);
    }catch(PDOException $e){
        die('impossible de ce connecter a la base de donnée '. $e->getMessage());

    }
?>
