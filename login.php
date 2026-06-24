<?php

 require './partials/utilitaires.php';
 if (isset($_SESSION['UGREP'])) {
    header('location:home.php');
 }


// SOUMISSION DU FORMULAIRE
if (isset($_POST['btnConnexion'])) {
    $login = input('login');
    $password = input('password');
    // VERIFIER LES CHAMPS S ILS SONT PAS VIDES

    if (empty($login) || empty($password)) {
        $error = '
           
           <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <strong>veuillez remplir les champs svp.</strong> 
           </div>
           
        
        ';
    }else {
        // APPEL DE LA FONCTION LOGIN()
        
        $user = login($login,sha1($password));
        if (count($user)>0) {
            $_SESSION['UGREP'] = $user;
            header('location: home.php');
        }else {
            $error = '
           
            <div class="alert alert-danger">
             <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
             <strong>Nom utilisateur ou Mot de passe incorrect.</strong> 
            </div>
            
         
         ';
        }

    }
}


?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CONNEXION</title>

        <!-- Bootstrap CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">

       
    </head>
    <body>
        <!-- container -->

        
        <div class="container">
            <br><br><br><br><br><br>
            <div class=" col-md-4 col-md-offset-4">
               <?=@$error?>
            </div>

            <div class="row">
                   <div class="col-md-4 col-md-offset-4" > 
                         <h2 class="text-danger text-center">Espace de connexion</h2>
                         <hr>

                         <form action="" method="post">
                            <!-- login -->
                             <div class="form-group">
                                <label for="login">Nom utilisateur : <strong class="text-danger">*</strong></label>
                                <input type="text" name="login" id="login" value="<?=@$login?>" required class="form-control">
                             </div>
                            <!-- /login -->
                             <!-- password -->
                             <div class="form-group">
                                <label for="password">Mot de passe: <strong class="text-danger">*</strong></label>
                                <input type="password" name="password" id="password" value="<?=@$password?>" required class="form-control">
                             </div>
                             <!--/password  -->
                             <!-- bouton de connexion -->
                               <div class="form-group text-center">
                                <button class="btn btn-primary btn-lg"  type="submit" name="btnConnexion">
                                    
                                    <span class="glyphicon glyphicon-log-in" aria-hidden="true"></span>
                                    Se connecter
                                </button>
                               </div>
                             <!-- / bouton de connexion-->

                             

                         </form>
                   </div>
            </div>
        </div>
        
         <!-- jQuery -->
        <script src="assets/js/jquery.min.js"></script>
        <!-- Bootstrap JavaScript -->
        <script src="assets/js/bootstrap.min.js"></script>
    </body>
</html>

