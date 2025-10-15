
<?php 
    require 'connexion.php';//relit le $pdo de la page precedente a cette page enfin toute la page tu vois!!!
    $reponse= $pdo->query('SELECT * FROM etudiants');
    // var_dump ($reponse);

    
    $etudiants=$reponse->fetchAll();
    // var_dump( $etudiants);//tableau associatif
?>
<table border="1">
    <tr>
        <td>ID</td>
        <td>Nom</td>
        <td>Prenom</td>
        <td>Email</td>
        <td>Photo</td>
        <td colspan="2">Action</td>
    </tr>
    <?php foreach($etudiants as $etudiant){ ?>
    <tr>
        <td><?= $etudiant['id']?></td>
        <td><?= $etudiant['Nom']?></td>
        <td><?= $etudiant['Prenom']?></td>
        <td><?= $etudiant['email']?></td>
        <td><img width="150px" height="150px" src="./images/<?=$etudiant['photo'];?>" alt="les photos"></td>
        <td><a href="editerEtudiant.php">Suprimer</a></td>
        <td><a href="suprimerEtudiant.php">Editer</a></td>
    </tr>
    <?php }?>
</table>
