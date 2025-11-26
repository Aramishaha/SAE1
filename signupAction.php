<?php


session_start();
require('database.php');

//validation du formulaire d'inscription
if(isset($_POST['validate'])){

    //Vérifier si l'utilisatteur a bien compléter tous les champs
    if(!empty($_POST['nom']) AND !empty($_POST['prenom']) AND !empty($_POST['email'])  AND !empty($_POST['telephone']) AND !empty($_POST['mot_de_passe'])){

        //Les données de l'utilisateur
        $utilisateur_nom = htmlspecialchars($_POST['nom']);
        $utilisateur_prenom = htmlspecialchars($_POST['prenom']);
        $utilisateur_email = htmlspecialchars($_POST['email']);
        $utilisateur_tel = htmlspecialchars($_POST['telephone']);
        $utilisateur_role =  'passager';
        $utilisateur_password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

        //Vérifier si l'utilisateur existe déja
        $checkIfUtilisateurAlreadyExists = $bdd->prepare('SELECT email FROM utilisateurs WHERE email = ? ');
        $checkIfUtilisateurAlreadyExists->execute(array($utilisateur_email));

        if($checkIfUtilisateurAlreadyExists->rowCount() == 0){

            //Insérer l'utilisateur dans la bdd
            //mettre en autoincrémentation l'id et appelé mdp password dans la base
            $insertUserOnWebsite = $bdd->prepare('INSERT INTO utilisateurs(nom, prenom, email, telephone, role, mot_de_passe)VALUES(?, ?, ?, ?, ?, ?)');
            $insertUserOnWebsite->execute(array($utilisateur_nom, $utilisateur_prenom, $utilisateur_email, $utilisateur_tel, $utilisateur_role, $utilisateur_password));

            //Récupérer les informations de l'utilisateur
            $getInfosOfThisUserReq = $bdd->prepare('SELECT id, nom, prenom, email, telephone, role FROM utilisateurs WHERE email = ?');
            $getInfosOfThisUserReq->execute(array($utilisateur_email));

            $userInfos = $getInfosOfThisUserReq->fetch();

            //Authentifier l'utilisateur sur le site et récupérer ses données dans des variables globales session
            $_SESSION['auth'] = true ;
            $_SESSION['id'] = $userInfos['id'];
            $_SESSION['nom'] = $userInfos['nom'];
            $_SESSION['prenom'] = $userInfos['prenom'];
            $_SESSION['email'] = $userInfos['email'];
            $_SESSION['telephone'] = $userInfos['telephone'];
            $_SESSION['role'] = $userInfos['role'];
            
            
            //Rediriger l'utilisateur vers la page d'acceuil
            
            header('Location: login.php');
            exit();
            
        }else{
            $errorMsg = "L'utilisateur existe déja sur le site";
        }

    }else{
        $errorMsg = "Veuillez compléter tous les champs...";
    }
}
?>