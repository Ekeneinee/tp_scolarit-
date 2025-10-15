<?php
require 'connexion.php';
  if(!empty($_POST['update_group'])){
        $nom= $_POST['nom'];
        $newName= $_POST['new_name'];
        $newRencontre= $_POST['Rencontre'];
        $newDescription= $_POST['new_description'];
        $chaine= "UPDATE groupe_scolaire SET Nom=?,Description=?,Rencontre=? WHERE Nom=?";
        $chaine2= "UPDATE etudiants SET groupe=? WHERE groupe=?";
        try{
           $requete= $pdo->prepare($chaine);
           $req= $pdo->prepare($chaine2);
           $requete->execute(array($newName,$newRencontre,$newDescription,$nom));
           $req->execute(array($newName, $nom));
        }catch(PDOException $e){
           die('Impossible de'.$e -> getMessage());
        }
  }
  elseif(!empty($_POST['create_group'])){
   $name= $_POST['nom'];
   $rencontre= $_POST['Rencontre'];
   $description= $_POST['description'];
   $effectif=0;
   $chaine= "INSERT INTO groupe_scolaire(Nom,Description,Rencontre,Effectif) VALUES (?,?,?,?)";
   try{
      $requete= $pdo->prepare($chaine);
      $requete->execute(array($name,$description,$rencontre,$effectif));
      
   }catch(PDOException $e){
      die('Impossible de'.$e->getMessage());
   }
  }
  elseif(!empty($_POST['delete_group'])){
      $nom= $_POST['nom'];
      $chaine= "DELETE FROM groupe_scolaire WHERE Nom=?";
      try{ 
         $req= $pdo->prepare($chaine);
         $req-> execute(array($nom));
      }catch(PDOException $e){
         die('Impossible de '.$e->getMessage());
      }
  }
  elseif(!empty($_POST['send_mail'])){
   $id= $_POST['nom'];
   $request= $pdo->query("SELECT * FROM etudiants WHERE groupe='$id'");
   $header= "Content-Type: text/plain; charset=utf-8\r\n";
   $header.= "From: mensahfelix273@gmail.com\r\n";
   $request = $pdo->prepare("SELECT email FROM etudiants WHERE groupe = ?");
   $request->execute([$id]);
   $emails = $request->fetchAll(PDO::FETCH_COLUMN);
   if (!empty($emails)) {
       foreach ($emails as $to) {
           if (mail($to, $_POST['objet'], $_POST['lettre'], $header)) {
               echo "Mail sent successfully to $to ✅<br>";
           } else {
               echo "Failed to send mail to $to.<br>";
           }
       }
   } else {
       echo "No recipients found for the group.";
   }
  }
  header('Location:applicationPage1.php');
?>