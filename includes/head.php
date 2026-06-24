<?php require 'partials/utilitaires.php';
  if (!isset($_SESSION['UGREP'])) {
    header('location:index.php');
 }
 $user = $_SESSION['UGREP'];


?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>G-REP</title>
        <!-- Bootstrap CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <!-- dataTables permet d'enrichir nos tableaux HTML -->
        <link href="assets/css/dataTables.min.css" rel="stylesheet">
    </head>
    <body>