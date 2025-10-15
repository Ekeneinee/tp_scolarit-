<?php
require 'connexion.php';
session_start();
if(!empty($_POST['delete'])){
    var_dump($_POST);
    $id= $_POST['id'];
    $Nom= $_POST['Nom'];
    $groupe= $_POST['groupe'];
    $chaine= "DELETE FROM etudiants WHERE id=? AND Nom=?";
    $second_chaine= "UPDATE groupe_scolaire SET Effectif= Effectif - 1 WHERE Nom=?";
    try{
        $requete= $pdo->prepare($chaine);
        $requete-> execute(array($id,$Nom));
        $req= $pdo->prepare($second_chaine);
        $req->execute(array($groupe));
    }catch(PDOException $e){
        die('Impossible'.$e->getMessage());
    }
    
}
elseif(!empty($_POST['edit'])){
    var_dump($_POST);
    $id= intval($_POST['id']);
    $nom= $_POST['Nom'];
    $prenom= $_POST['Prenom'];
    $groupe= $_POST['groupe'];
    $photo=$_FILES['photo']['name'];
            $tmpname=$_FILES['photo']['tmp_name'];
            move_uploaded_file($tmpname,"./images/$photo");
    $email= $_POST['email'];
    $req= $pdo-> query("SELECT * FROM etudiants WHERE id='$id'");
    $etudiant= ($req ->fetchAll())[0];
     var_dump($etudiant);
    $chaine="UPDATE etudiants SET Nom=?,Prenom=?,email=?,photo=?,groupe=? WHERE id=?";
    $chaine2= "UPDATE groupe_scolaire SET Effectif= Effectif - 1 WHERE Nom=?";
    $chaine3= "UPDATE groupe_scolaire SET Effectif= Effectif + 1 WHERE Nom=?";
    try{
        $requete= $pdo-> prepare($chaine);
        $requete->execute(array($nom,$prenom,$email,$photo,$groupe,$id));
        if($etudiant['groupe']!==$groupe){
            $req2= $pdo-> prepare($chaine2);
            $req3= $pdo-> prepare($chaine);
            $req2->execute(array($etudiant['groupe']));
            $req3->execute(array($groupe));
            echo 'ok';
        }
        
    }catch(PDOException $e){
        die('Impossible de '.$e-> getMessage());
    }
}
elseif(!empty($_POST['addNew'])){
    $nom = $_POST['Nom'];
            $prenom= $_POST['Prenom'];
            $email= $_POST['email'];
            $photo=$_FILES['photo']['name'];
            $tmpname=$_FILES['photo']['tmp_name'];
            $groupe= $_POST['groupe'];
            move_uploaded_file($tmpname,"./images/$photo");
            $chaine = "INSERT INTO etudiants(nom,prenom,email,photo,groupe) 
                                VALUES(?,?,?,?,?)";
            $second_chaine= "UPDATE groupe_scolaire SET Effectif= Effectif + 1 WHERE Nom=?";
            try {
                $requete=$pdo->prepare($chaine);//la methode de pdo prepare $chaine
                $requete->execute(array($nom,$prenom,$email,$photo,$groupe));
                $req= $pdo->prepare($second_chaine);
                $req->execute(array($groupe));
            } catch (PDOException $ex) {
                die('impossible'.$ex->getMessage());
            }
}
header('Location:applicationPage1.php');
?>