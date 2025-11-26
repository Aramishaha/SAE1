<?php

// Inclure Flight
require 'includes/flight/Flight.php';

// Inclure Smarty (VERSION 5 pour PHP 8)
require 'includes/smarty-5.6.0/libs/Smarty.class.php';

// IMPORTANT : Configure la base path pour Flight
Flight::set('flight.base_url', '/SAE1/TP3');

// Configuration de Smarty avec Flight - VERSION 5
Flight::register('view', 'Smarty\Smarty', array(), function($smarty){
    $smarty->setTemplateDir('./templates/');
    $smarty->setCompileDir('./templates_c/');
    $smarty->setConfigDir('./config/');
    $smarty->setCacheDir('./cache/');
});

// Ajouter la méthode render à Flight
Flight::map('render', function($template, $data){
    Flight::view()->assign($data);
    Flight::view()->display($template);
});

// Inclure les routes
require 'routes.php';

// Démarrer Flight
Flight::start();
?>