<?php
// demarrer une session
session_start();
// session_destroy(); // detruire toutes la session

unset($_SESSION['UGREP']); //supprimer une variable

header('location:login.php');//REDIRECTION SUR LA PAGE LOGIN.PHP

?>






