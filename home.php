<?php require './includes/head.php'?>
<?php require './includes/nav.php'?>

<!-- Corps de la page Home -->
<div class="container">
    <!-- Champ de rehcerche -->
    <div class="row">
        <div class="col-md-12">
            <!-- rechercher  -->
             <input type="text" class="form-control search" placeholder="Rechercher une personne">
        </div>
    </div>
    <div class="resultat"></div>
    <!-- Liste des personnes -->
        <br>
    <div class="panel panel-info">
          <div class="panel-heading">
                <h3 class="panel-title">Liste des personnes</h3>
          </div>
            <div class="panel-body">
            <div class="liste-personne">
                <?php
                // recuperation de la table personne et les champs au niveau de la base
                 $listePersonnes = getRecordTable('personne','nom');
                    foreach ($listePersonnes as $key => $row) { ?>
                    <div class="col-md-4 ">
                        <h5>Nom : <?=$row['nom']?></h5>
                        <h5>Prénom : <?=$row['prenom']?></h5>
                        <h5>Email : <?=$row['email']?></h5>
                        <hr>
                            <!-- Bouton de modification -->
                        <?php include 'includes/modal_modifier_personne.php';?>
                        <a href="#edit-<?=$row['idp']?>" data-toggle="modal" class="btn btn-info">
                            
                            <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                            Modifier
                        </a>
                        <!-- Bouton de suppression -->
                        <a href="<?=$row['idp']?>" table ="personne" field ="idp"  class="btn btn-danger btnDelete">   
                                        <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                        Supprimer
                                    </a>
                        <!-- Bouton pour voir le contact -->
                        <a href="contact_Personne.php?sm=<?=sha1('blolajoie').'&idp='.$row['idp']?>&blolajoie" class="btn btn-info">
                            
                            <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>
                            Contacts
                        </a>

                    </div>
               <?php } ?> 
            </div>
          
        </div>
    
</div>

<?php require './includes/footer.php';?>
