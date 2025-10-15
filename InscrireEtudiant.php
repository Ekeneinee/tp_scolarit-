<?php
    var_dump($_POST);
    // var_dump($_FILES);
    require 'connexion.php';
    if(!empty($_POST['Enregistrer'])){
        if(empty($_POST['nom']) or empty($_POST['email']) or empty($_FILES['photo'])){ //si l'un de ces deux champ est vide ca affiche cela
        echo "veillez entrer le nom , la photo et l'addresse email";
        }else {
            $nom = $_POST['nom'];
            $prenom= $_POST['prenom'];
            $email= $_POST['email'];
            $photo=$_FILES['photo']['name'];
            $tmpname=$_FILES['photo']['tmp_name'];
            move_uploaded_file($tmpname,"./images/$photo");
            $chaine = "INSERT INTO etudiants(nom,prenom,email,photo) 
                                VALUES(?,?,?,?)";
            try {
                $requete=$pdo->prepare($chaine);//la methode de pdo prepare $chaine
                $requete->execute(array($nom,$prenom,$email,$photo));
            } catch (PDOException $ex) {
                die('impossible'.$ex->getMessage());
            }
            
            header('Location:afficherEtudiants.php');
        }
    }

?>