<?php
require_once 'connexion.php';
    // var_dump($_POST);
    if(!empty($_POST['Connexion'])){
        if( empty($_POST['connect_username']) or empty($_POST['connect_password'])){
            echo "Veuillez entrer le nom d'utilisateur et le mot de passe";
            
            echo "<a href='index.html'>retourner à la page de connexion</a>";
        }else {
            $username= strtoupper($_POST['connect_username']);
            $password= $_POST['connect_password'];

            $chaine = "SELECT * FROM utilisateur WHERE username=?";
            try{
                $requete= $pdo -> prepare(($chaine));
                $requete->execute(array($username));
                $tab1= ($requete->fetchAll());
                $tab1?$tab2= $tab1[0]: $tab2= ['password'=>'', 'username'=>''];
                if(!empty($tab2['password']) and !empty($tab2['username'])){
                    if(password_verify($password, $tab2['password'])){
                        session_start();
                        $_SESSION['user_info']= $tab2;
                        echo 'ok';
                        var_dump($_SESSION);
                        header('Location:applicationPage1.php');
                        die();
                    }else{
                        echo 'Le mot de passe est invalide';
                        echo'<a href="index.html">retourner à la page de connexion</a>';
                    }
                }else{
                    echo 'Le nom d\'utilisateur est invalide';
                    echo'<a href="index.html">retourner à la page de connexion</a>';

                }
            }catch(PDOException $ex){
                die('impossible'.$ex->getMessage());
            }

        }
    }
// admin, secretfield, lion666
?>
