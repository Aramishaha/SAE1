<?php
    try {
        $bdd=new PDO('mysql:host=localhost;dbname=sae1;charset=utf8','root','');
    } catch (Exception $e) {
        die('Une erreur a été trouvé : ' . $e->getMessage());
    }
?>
