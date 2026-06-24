<?php require 'includes/head.php';?>
<?php require 'includes/nav.php';?>
<?php

$idp = @$_GET['idp']; //Récupération de l'identifiant de la personne
// Recuperation de personne à partir de son idp
$personne = existe('personne','idp', $idp);
// Recuperation des contacts des 
$contacts = existe('numero','personne',$idp,'all');
// var_dump($contacts)
?>
 <div class="container">
    <h2>
        Les numéros de : <?=$personne['nom'].' '.$personne['prenom']?>
        &nbsp;&nbsp;
        <a data-toggle="modal" href='#add-contact' href="" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
            Nouveau contact
        </a>
    </h2>
    <hr>
    
    <div class="table-responsive">
        <table class="table table-hover" id="listeTable">
            <thead>
                <tr>
                    <th>#</th>
                     <th>Numéro</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                     $i = 0;
                    foreach ($contacts as $key => $row) {
                     $i++; ?>
                            <tr>
                                <td><?=$i?></td>
                                <td><?=$row['libelle']?></td>
                                <td>
                                    <?php include 'includes/modal_modifier_contact.php';?>
                                    <a href="#update-<?=$row['idnum']?>" data-toggle="modal" class="btn btn-info">   
                                        <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                        Modifier
                                    </a>
                                    <a href="<?=$row['idnum']?>" table ="numero" field ="idnum"  class="btn btn-danger btnDelete">   
                                        <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                        Supprimer
                                    </a>
                                </td>
                            </tr>
               <?php } ?>
             
            </tbody>
        </table>
    </div>
    
 </div>
<?php require 'includes/modal_ajouter_contact.php';?>
<?php require 'includes/footer.php';?>
