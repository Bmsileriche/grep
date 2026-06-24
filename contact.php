<?php require 'includes/head.php';?>
<?php require 'includes/nav.php';?>
<?php



// Recuperation des contacts des  personnes
$contacts = listeContact();
// var_dump($contacts)
?>
 <div class="container">
    <h2>
    <!-- <??> -->
        LISTE DES CONTACTS :
    </h2>  
    <hr>
    
    <div class="table-responsive">
        <table class="table table-hover" id="listeTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>nom</th>
                    <th>prenom</th>
                     <th>numero</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $i = 0;
                foreach ($contacts as $key => $row) {
                 $i++; ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=$row['nom']?></td>
                        <td><?=$row['prenom']?></td>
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
