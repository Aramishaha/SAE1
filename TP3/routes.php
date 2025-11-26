<?php

// Inclure la connexion à la base de données
require_once 'database.php';

// Route d'accueil - Redirige vers login
Flight::route('GET /', function(){
    Flight::redirect('/SAE1/TP3/login');
});

// Route GET - Afficher le formulaire de connexion
Flight::route('GET /login', function(){
    // Démarrer la session si pas déjà démarrée
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    Flight::render('login.tpl', array(
        'errorMsg' => ''
    ));
});

// Route POST - Traiter la connexion
Flight::route('POST /login', function(){
    global $bdd;
    
    // Démarrer la session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if(isset($_POST['validate'])){
        
        if(!empty($_POST['email']) && !empty($_POST['mot_de_passe'])){
            
            $utilisateur_email = htmlspecialchars($_POST['email']);
            $utilisateur_password = $_POST['mot_de_passe'];
            
            // Vérifier si l'utilisateur existe
            $checkUser = $bdd->prepare('SELECT * FROM utilisateurs WHERE email = ?');
            $checkUser->execute(array($utilisateur_email));
            
            if($checkUser->rowCount() > 0){
                $userInfos = $checkUser->fetch();
                
                // Vérifier le mot de passe
                if(password_verify($utilisateur_password, $userInfos['mot_de_passe'])){
                    
                    // Authentifier l'utilisateur
                    $_SESSION['auth'] = true;
                    $_SESSION['id'] = $userInfos['id'];
                    $_SESSION['nom'] = $userInfos['nom'];
                    $_SESSION['prenom'] = $userInfos['prenom'];
                    $_SESSION['email'] = $userInfos['email'];
                    $_SESSION['telephone'] = $userInfos['telephone'];
                    $_SESSION['role'] = $userInfos['role'];
                    
                    // Rediriger vers le dashboard
                    Flight::redirect('/SAE1/TP3/dashboard');
                    
                } else {
                    Flight::render('login.tpl', array(
                        'errorMsg' => 'Mot de passe incorrect'
                    ));
                }
                
            } else {
                Flight::render('login.tpl', array(
                    'errorMsg' => 'Email incorrect'
                ));
            }
            
        } else {
            Flight::render('login.tpl', array(
                'errorMsg' => 'Veuillez remplir tous les champs'
            ));
        }
    }
});

// Route GET - Afficher le formulaire d'inscription
Flight::route('GET /signup', function(){
    Flight::render('signup.tpl', array());
});

// Route POST - Traiter l'inscription
Flight::route('POST /signup', function(){
    global $bdd;
    
    if(isset($_POST['validate'])){
        
        if(!empty($_POST['nom']) && !empty($_POST['prenom']) && 
           !empty($_POST['email']) && !empty($_POST['telephone']) && 
           !empty($_POST['mot_de_passe'])){
            
            $utilisateur_nom = htmlspecialchars($_POST['nom']);
            $utilisateur_prenom = htmlspecialchars($_POST['prenom']);
            $utilisateur_email = htmlspecialchars($_POST['email']);
            $utilisateur_tel = htmlspecialchars($_POST['telephone']);
            $utilisateur_role = 'passager';
            $utilisateur_password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
            
            // Vérifier si l'utilisateur existe déjà
            $checkUser = $bdd->prepare('SELECT email FROM utilisateurs WHERE email = ?');
            $checkUser->execute(array($utilisateur_email));
            
            if($checkUser->rowCount() == 0){
                
                // Insérer l'utilisateur
                $insertUser = $bdd->prepare('INSERT INTO utilisateurs(nom, prenom, email, telephone, role, mot_de_passe) VALUES(?, ?, ?, ?, ?, ?)');
                $insertUser->execute(array($utilisateur_nom, $utilisateur_prenom, $utilisateur_email, $utilisateur_tel, $utilisateur_role, $utilisateur_password));
                
                // Rediriger vers la page de connexion avec message de succès
                Flight::render('signup.tpl', array(
                    'successMsg' => 'Inscription réussie ! Vous pouvez maintenant vous connecter.'
                ));
                
            } else {
                Flight::render('signup.tpl', array(
                    'errorMsg' => 'Cet email est déjà utilisé'
                ));
            }
            
        } else {
            Flight::render('signup.tpl', array(
                'errorMsg' => 'Veuillez remplir tous les champs'
            ));
        }
    }
});

// Route - Dashboard (page protégée)
Flight::route('GET /dashboard', function(){
    
    // Démarrer la session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Vérifier si l'utilisateur est connecté
    if(!isset($_SESSION['auth']) || $_SESSION['auth'] !== true){
        Flight::redirect('/SAE1/TP3/login');
        return;
    }
    
    Flight::render('dashboard.tpl', array(
        'nom' => $_SESSION['nom'],
        'prenom' => $_SESSION['prenom'],
        'email' => $_SESSION['email'],
        'telephone' => $_SESSION['telephone'],
        'role' => $_SESSION['role']
    ));
});

// Route - Déconnexion
Flight::route('GET /logout', function(){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    Flight::redirect('/SAE1/TP3/login');
});

?>