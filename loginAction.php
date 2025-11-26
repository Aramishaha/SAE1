<?php
require('database.php');

//validation du formulaire d'inscription
if(isset($_POST['validate'])){

    //Vérifier si l'utilisatteur a bien compléter tous les champs
    if(!empty($_POST['email']) AND !empty($_POST['mot_de_passe'])){

        //Les données de l'utilisateur
        $utilisateur_email = htmlspecialchars($_POST['email']);
        $utilisateur_password = $_POST['mot_de_passe'];


        //Vérifie si l'utilisateur existe
        $chechIfUserExists = $bdd->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $chechIfUserExists->execute(array($utilisateur_email));

        if($chechIfUserExists->rowCount() > 0){


            //Récupérer les données de l'utilisateur
            $userInfos = $chechIfUserExists->fetch();
            
            //Vérifier si le mot de passe est correct( si le pseudo existe)
            if(password_verify($utilisateur_password, $userInfos['mot_de_passe'] )){

                    //Authentifier l'utilisateur sur le site et récupérer ses données dans des variables globales session
                
                    $_SESSION['auth'] = true ;
                    $_SESSION['id'] = $userInfos['id'];
                    $_SESSION['nom'] = $userInfos['nom'];
                    $_SESSION['prenom'] = $userInfos['prenom'];
                    $_SESSION['email'] = $userInfos['email'];
                    $_SESSION['telephone'] = $userInfos['telephone'];
                    $_SESSION['role'] = $userInfos['role'];
                    $_SESSION['login.php'] = "ok";
                    //Rediriger l'utilisateur vers la page d'acceuil
                    header('Location:dashboard.php');
                    exit();

            }else{
                $errorMsg = "Votre mot de passe est incorrect...";
            }
            
        }else{
            $errorMsg = "Votre pseudo est incorrect...";
        }

     
            
      

    }else{
        $errorMsg = "Veuillez compléter tous les champs...";
    }
}




?>