<?php 
SESSION_start();     
require 'functions.php';

// Champ du formulaire
function input($name){
    $result = '';
    if (isset($_POST[$name])) {
       $result = htmlspecialchars(trim($_POST[$name]));
    }

    return $result;
}