<?php
require('database.php');

// Vérifier que l'utilisateur est connecté
if(!isset($_SESSION['id'])){
    header('Location: login.php');
    exit();
}

// Validation du formulaire de création de trajet
if(isset($_POST['validate'])){

    // NIVEAU 1 : Vérifier que tous les champs sont remplis
    if(!empty($_POST['depart']) AND !empty($_POST['arrive']) AND !empty($_POST['date']) 
       AND !empty($_POST['heure']) AND !empty($_POST['place_totales']) 
       AND !empty($_POST['place_dispo']) AND !empty($_POST['prix']) 
       AND !empty($_POST['statut'])){

        // NIVEAU 2 : Nettoyer et valider les données
        $lieu_depart = htmlspecialchars(trim($_POST['depart']));
        $lieu_arrivee = htmlspecialchars(trim($_POST['arrive']));
        $date_trajet = htmlspecialchars($_POST['date']);
        $heure_depart = htmlspecialchars($_POST['heure']);
        $places_totales = intval($_POST['place_totales']);
        $places_disponibles = intval($_POST['place_dispo']);
        $prix = floatval($_POST['prix']);
        $statut = htmlspecialchars($_POST['statut']);
        $conducteur_id = intval($_SESSION['id']);

        // NIVEAU 3 : Validations métier (logique de l'application)
        
        // Vérifier que la date n'est pas dans le passé
        $date_actuelle = date('Y-m-d');
        if($date_trajet < $date_actuelle){
            $errorMsg = "La date du trajet ne peut pas être dans le passé.";
        }
        // Vérifier que les places disponibles ne dépassent pas les places totales
        elseif($places_disponibles > $places_totales){
            $errorMsg = "Le nombre de places disponibles ne peut pas dépasser le nombre de places totales.";
        }
        // Vérifier que le nombre de places est raisonnable
        elseif($places_totales < 1 || $places_totales > 8){
            $errorMsg = "Le nombre de places doit être entre 1 et 8.";
        }
        // Vérifier que le prix est positif
        elseif($prix < 0){
            $errorMsg = "Le prix ne peut pas être négatif.";
        }
        // Vérifier que le statut est valide
        elseif(!in_array($statut, ['actif', 'complet', 'annule'])){
            $errorMsg = "Le statut sélectionné n'est pas valide.";
        }
        // Si tout est bon, insérer dans la base de données
        else {
            // NIVEAU 4 : Requête préparée (protection SQL)
            $insertTrajet = $bdd->prepare('INSERT INTO trajets(conducteur_id, lieu_depart, lieu_arrivee, date_trajet, heure_depart, places_totales, places_disponibles, prix, statut) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $insertTrajet->execute(array($conducteur_id, $lieu_depart, $lieu_arrivee, $date_trajet, $heure_depart, $places_totales, $places_disponibles, $prix, $statut));

            $successMsg = "Votre trajet a été créé avec succès !";
            
            // Redirection après 2 secondes
            header('Refresh: 2; URL=index.php');
        }

    } else {
        $errorMsg = "Veuillez compléter tous les champs obligatoires.";
    }
}
?>