<?php 
session_start();
require('createTrajetAction.php'); // On inclut le fichier d'action ici
?>
<?php include 'head.php'; ?>

<!DOCTYPE html>
<html lang="fr"> <!-- Changé en français -->

<body>
    <br><br>
    <form class="container" method="POST" action=""> 

        <!-- Affichage des messages d'erreur ou de succès -->
        <?php 
        if(isset($errorMsg)){ 
            echo '<div class="alert alert-danger">'.$errorMsg.'</div>'; 
        }
        if(isset($successMsg)){ 
            echo '<div class="alert alert-success">'.$successMsg.'</div>'; 
        }
        ?>

        <h2>Créer un nouveau trajet</h2>
        <br>

        <div class="mb-3">
            <label for="depart" class="form-label">Lieu de départ *</label>
            <input type="text" class="form-control" id="depart" name="depart" required>
        </div>
        
        <div class="mb-3">
            <label for="arrive" class="form-label">Lieu d'arrivée *</label>
            <input type="text" class="form-control" id="arrive" name="arrive" required>
        </div>
        
        <div class="mb-3">
            <label for="date" class="form-label">Date du trajet *</label>
            <input type="date" class="form-control" id="date" name="date" required>
        </div>
        
        <div class="mb-3">
            <label for="heure" class="form-label">Heure de départ *</label>
            <input type="time" class="form-control" id="heure" name="heure" required>
        </div>
        
        <div class="mb-3">
            <label for="place_totales" class="form-label">Places totales *</label>
            <input type="number" class="form-control" id="place_totales" name="place_totales" min="1" max="8" required>
        </div>
        
        <div class="mb-3">
            <label for="place_dispo" class="form-label">Places disponibles *</label>
            <input type="number" class="form-control" id="place_dispo" name="place_dispo" min="1" max="8" required>
        </div>
        
        <div class="mb-3">
            <label for="prix" class="form-label">Prix par personne (€) *</label>
            <input type="number" class="form-control" id="prix" name="prix" min="0" step="0.50" required>
        </div>
        
        <div class="mb-3">
            <label for="statut" class="form-label">Statut *</label>
            <select class="form-control" id="statut" name="statut" required>
                <option value="">-- Choisir un statut --</option>
                <option value="actif">Actif</option>
                <option value="complet">Complet</option>
                <option value="annule">Annulé</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary" name="validate">Créer le trajet</button>
        
        <br><br>
        <a href="index.php"><p>Retour à l'accueil</p></a>
    </form>
    
</body>
</html>
