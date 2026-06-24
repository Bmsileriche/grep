<?php
require 'utilitaires.php';

btnAddPerson();
// Btn ajout de personne
function btnAddPerson(){
    global $message;
    // Soumission du formulaire(btnAddPersonne recuperer dans modal_ajouter_personne)
    if (isset($_POST['btnAddPerson'])) {
        // Récupération des valeurs du champs
        $nom = input('nom');
        $prenom = input('prenom');
        $email = input('email');
        $tel = input('libelle'); // Numéro de téléphone
        $vEmail = existe('personne','email',$email);
        $vTel = existe('numero','libelle',$tel);
        // Vérification de champ
        if (empty($nom)) {
            $message['msg'] ="Veuillez entrer un nom svp.";
        } elseif (!empty($email) && count($vEmail) > 0){
            $message['msg'] = "$email existe déjà.";              
    } elseif (empty($tel)) {
        $message['msg'] = "Veuillez entrez un numéro de téléphone";
    } elseif (count($vTel) > 0) {
        $message['msg'] = "$tel existe déjà.";
    } else {
        // Insertion de personne et de son numéro
        $table1 = 'personne'; //Table personne dans la base de données
        $idp = codeGen('P-','personne','idp'); //Identifiant de la personne 
        $data1 = [
            'idp' =>$idp,
            'nom' =>$nom,
            'prenom' =>$prenom,
            'email' => $email
        ];
        $addP = insert($table1,$data1); // $addP reçoit true ou false
        if ($addP) {
            $table2 = 'numero'; // Table numero dans la base de données
            $data2 = [
                'libelle' => $tel,
                'personne' => $idp
            ];

        $addT = insert($table2,$data2);
        if ($addT) {
            $message['msg'] = "Personne enregistrée avec succès.";
            $message['code'] = 200;
        } else {
            $message['msg'] = "Numéro non enregistré.";
        }
        } else {
            $message['msg'] = "Personne non enregistrée.";
        }
     }
     echo json_encode($message);
     return;
  }
}

// btn Ajout de numero
btnAddNumero();
function btnAddNumero(){
    global $message;
    // Soumission du formulaire 
    if (isset($_POST['btnAddNumero'])){
        // Récuperer les champs
        $libelle = input('libelle'); //Représente le numéro de telephone
        $personne = input('personne'); //Est caché dans le formulaire et est l'id de la personne
        // Vérification de champs
        $vTel = existe('numero','libelle',$libelle);
        if (empty($libelle)){
            $message['msg'] ="Veuillez entrer un numero svp.";
        } elseif (count($vTel)>0){
            $message['msg'] ="$libelle existe déjà.";
        }else {
            // Enregistrement du contact
            $table = "numero";
            $data = [
                'libelle' => $libelle,
                'personne' => $personne
            ];
            $add = insert($table,$data);
            if ($add){
                $message['msg'] = "Numéro enregistré avec succès";
                $message['code'] = 200;
            } else {
                $message['msg'] = "Numéro non enregistrement.";
            }
        }

        echo json_encode($message);
        return;

    }
}

// btn modifier numero
btnUpdateNumero();
function btnUpdateNumero(){
    global $message;
    if(isset($_POST['btnUpdateNumero'])){
        // var_dump($_POST);
        $libelle = input('libelle');
        $idnum = input('idnum');
        $vTel = existe('numero', 'libelle', $libelle);
        if (empty($libelle)) {
            $message['msg'] ="Veuillez entrer un numero de telephone svp";
        }elseif (count($vTel) >0 && $vTel['idnum'] != $idnum) {
            $message['msg'] ="$libelle existe déjà.";
        }else {
            // modification
            $table = 'numero';
            $data = [
                'libelle' =>$libelle,
                'idnum'=>$idnum
            ];
            $update = update($table,$data); //appel de la fonction modification 
            if ($update) {
                $message['msg'] = "Numero modifier avec success.";
                $message['code'] = 200;
            }else {
                $message['msg'] = "Aucune modification apporteé.";
            }
        }

        echo json_encode($message);
        return;
    }
}
// btn suppression de données
btnDelete();
function btnDelete(){
    global $message;
    if (isset($_POST['btnDelete'])) {
        $table = input('table');
        $field = input('field');
        $value = input('value');
        // supprimer le dernier numero, la page sera diriger vers home.php 
        if ($table == 'numero') {
            $vTel=existe('numero' , 'idnum' , $value);
            $numbers= existe('numero' ,'personne' , $vTel['personne'],'all');
            $nbreTel = count($numbers);
            if ($nbreTel == 1) {
                $delete = delete('personne','idp',$vTel['personne']);
                if ($delete) {
                    $message ['title'] = "suppression du  numéro ";
                    $message ['msg'] = "numéro supprimer avec succès ";
                    $message ['page'] ="home";
                    $message ['code'] =200;
        
                }else {
                    $message ['msg'] = "numéro non supprimé. ";
                }
            }else {
                $delete = delete($table ,$field ,$value);
                if ($delete){
                    $message ['title'] = "suppression  du numéro ";
                    $message ['msg'] = "numéro supprimer avec succès ";
                    $message ['page'] ="";
                    $message ['code'] =200;
        
                }else {
                    $message ['msg'] = "numéro non supprimé. ";
                }
            }
        }else {
            $delete = delete($table ,$field ,$value);
            //  test de $delete
            if ($delete) {
                $message ['title'] = "suppression ";
                $message ['msg'] = "suppression effectuee avec succès ";
                $message ['page'] ="";
                $message ['code'] =200;
    
            }else {
                $message ['msg'] = " suppression non effectuee. ";
            }
        }
        // appel de la fonction de suppression
      
        echo json_encode($message);
        return;
    }
}


// btn modifier personne
btnUpdatePerson();
// Btn ajout de personne
function btnUpdatePerson(){
    global $message;

    // Soumission du formulaire
    if (isset($_POST['btnUpdatePerson'])) {
        // Récupération des valeurs des champs
        $nom = input('nom');
        $prenom = input('prenom');
        $email = input('email');
        $idp = input('idp'); // identifiant de personne
        $vEmail = existe('personne','email',$email);
        
        // Vérification de champ
        if (empty($nom)) {
            $message['msg'] ="Veuillez entrer un nom svp.";
        } elseif (!empty($email) && count($vEmail) > 0 && $vEmail['idp'] != $idp){
            $message['msg'] = "$email existe déjà.";              
    
    } else {
        // modification de personne et de son numéro
        $table = 'personne'; //Table personne dans la base de données
       
        $data = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'idp' =>$idp
        ];
        $update = update($table,$data); // $addP reçoit true ou false
        if ($update) {
            $message['msg'] = "Personne modifiee avec succès.";
            $message['code'] = 200;
        
        } else {
            $message['msg'] = "Personne non modifiee.";
        }
     }
     echo json_encode($message);
     return;
  }
}

// champ de recherche 
btnSearch();
function btnSearch(){
     if(isset($_POST['btnSearch'])){
        $search = input('search');
        $liste = searchPerson($search);
        foreach ($liste as $key => $row) { ?>
            <div class="col-md-4 ">
                <h5>Nom : <?=$row['nom']?></h5>
                <h5>Prénom : <?=$row['prenom']?></h5>
                <h5>Email : <?=$row['email']?></h5>
                <hr>
                    <!-- Bouton de modification -->
                <?php include '../includes/modal_modifier_personne.php';?>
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
       <?php } 
     }
      
}