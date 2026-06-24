<?php 
// Variable de message
$message = [
    'msg' => 'Impossibilité',
    'code' => 400
];
// Connexion à la base de données
function getCon(){
    // Parametres de la connexion
    $con = null;
    $username = 'root';
    $password = '';
    $url = 'mysql:host=localhost;dbname=db_grep';
    // Options
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    // Etablir la connexion
    try {
        // Création de l'objet PDO 
        $con = new PDO($url,$username,$password,$options);
    } catch (\Throwable $th) {
        die("Erreur de connexion :" .$th->getMessage());
    }
    // Retourner la connexion
    return $con;
}

// Les tuples d'une table(afficher toutes les personnes dans le panel )
// récupérer toutes les lignes d'une table dans une base de données, avec éventuellement un tri sur un champ donné.
function getRecordTable($table,$field='',$order='ASC'){
    // Resultat final
    $result = [];
    // La requête sql
    $sql = "SELECT * FROM $table";
    if (!empty($field)) {
        $sql.= " ORDER BY $field $order";
    }
    try {
         // Préparer la requete
         $query = getCon()->prepare($sql);
        //  Exécution de la requête
        $query->execute([]);
        // Récupération des tuples
        if ($query->rowCount() > 0) {
            $result = $query -> fetchAll();
        }
      } catch (\Throwable $th) {
        die("Erreur de selection $table :" .$th->getMessage());
    }

    // Renvoyer le resultat
    return $result;
}


// Insertion de table(creation(ajouter) de nouvelle valeur)
function insert($table,array $data){
    $result = false;
    // La requête SQL
    $sql = "INSERT INTO $table (";
    $i = 0; //Compte le nombre de parametre
    $taille = count($data); //Permet de donner la taille du tableau
    // Parcourir le tableau
    // INSERT INTO ma_table (nom,age) VALUES (
    foreach ($data as $key => $value) {
        if ($i == ($taille-1)) {
            $sql.=$key.") VALUES (";
        } elseif($i != $taille){
            $sql.= $key.",";
        }
        $i++;
    }

    // Bloc des valeurs
   $i = 0;
   $tabValeur = []; //Le tableau des valeurs
   foreach ($data as $key => $value) {
        $tabValeur[] = $value; //Permet de remplir le tableau des valeurs
        if ($i == ($taille-1)) {
            $sql.="?)";
        } elseif($i != $taille){
            $sql.="?,";
        }
        $i++;
    }

try {
    // Preparer la requete
    $query = getCon() -> prepare($sql);
    // Executer la requte 
    $result = $query->execute($tabValeur);
} catch (\Throwable $th) {
    die("Erreur d'insertion $table :" .$th->getMessage());
}

    return $result;
}

// Générateur de code ou id ou num
function codeGen($prefixe,$table,$field){
    do {  
        $time = date('YmdHis'); // Ex: 20250805154234
        $random = mt_rand(1000,9999); // Genere 4 chiffres
        $code = $prefixe.$time.$random;
        // Vérification de l'uniciter dans la base
        $sql = "SELECT COUNT(*) FROM $table WHERE $field = ?";
        $query = getCon()->prepare($sql); //Préparer la requête
        $query->execute([$code]); //Executer la requête
        $exist = $query->fetchColumn();
    } while ($exist > 0); //Recommencer si le code existe
    // Renvoyer le code
   return $code;
}

// Existence 
function existe($table,$field,$value,$type='one'){
    // Resultat 
    $result = [];
    // Requete sql(creation(ajouter))
    $sql = "SELECT * FROM $table WHERE $field = ?";

    try {
        // Préparer la requete
        $query = getCon()->prepare($sql);
        // Exécution de la requete
        $query -> execute([$value]);
        // Nombre de ligne 
        if ($query->rowCount() > 0) {
        // Test sur la variable $type
        if ($type == 'one') {
            $result = $query->fetch();
        } else {
            $result = $query->fetchAll();
        }
        }
    } catch (\Throwable $th) {
        die("Erreur de selection $table : ".$th->getMessage());
    }
    // Renvoyer le resultat 
    return $result;
}

// modification de la table 
function update($table, array $data){
    $result = false;
    // requete sql
    $sql = "UPDATE $table SET ";
    $i = 0; // nombre de parametre
    $taille = count($data); // taille du tableau data
    $tabValeur = []; // tableau des valeurs pour la methode  execute des PDO
    foreach ($data as $key => $value) {
        $tabValeur[] = $value; // remplissage du tableau value
        $i++;
        if ($i == ($taille - 1)) {   
            $sql.= $key." = ?";
        }elseif ($i != $taille) {
            $sql.= $key." =?,"; 
        }elseif ($i == $taille) {
            $sql.= " WHERE ".$key." =?";
        }
    }

    try {
        // praparer la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $result = $query->execute($tabValeur);
    } catch (\Throwable $th) {
        die("Erreur de modification de $table : ".$th->getMessage());
    }
    // renvoyer le resultat
    return $result;
}
// fonction de suppression
function delete($table , $field , $value){
    $result = false; // resultat
    // la requete sql
    $sql = "DELETE FROM $table WHERE $field=?";
    try {
        // preparer la requete
        $query =getCon()->prepare($sql);
        // execution  de la requete
        $result =$query-> execute([$value]);
    } catch (\Throwable $th) {
        die("erreur de suppression $table : ".$th->getMessage());
    }
    // renvoyer le resultat
    return $result ;
}

//  FONCTION DE RECHERCHE SELON LE NOM, PPRENOM ou EMAIL
function searchPerson($search){
    $result = [];

    // la requete sql
    $sql = " SELECT * FROM personne WHERE (nom LIKE '%".$search."%' ) OR (prenom LIKE '%".$search."%' ) OR (email LIKE '%".$search."%' )";
    // 
    try {
    // preparer la requete
        $query = getCon()->prepare($sql);
      // executé la requete
       $query-> execute([]);
    if ($query->rowCount()> 0) {
        $result = $query->fetchAll();
    
    }
    } catch (\Throwable $th) {
        die("erreur :".$th->getMessage());
    }
    
return $result;
}

// Liste contacts
function listeContact(){
    $result = [];

    // la requete sql
    $sql = " SELECT * FROM personne p,numero n WHERE p.idp = n.personne ORDER BY  p.nom ";
    // 
    try {
        // preparer la requete
        $query = getCon()->prepare($sql);
      // executé la requete
       $query-> execute([]);
    if ($query->rowCount()> 0) {
        $result = $query->fetchAll();
    
    }
    } catch (\Throwable $th) {
        die("erreur :".$th->getMessage());
    }
    
return $result;
}

// LOGIN UTILISATEUR
function login($login,$password){
    $result = [];

    // la requete sql (la liste des personnes )
    $sql = " SELECT id,login FROM  users WHERE login = ? AND password = ?  ";
    // 
    try {
        // preparer la requete
        $query = getCon()->prepare($sql);
      // executé la requete
       $query-> execute([$login,$password]);
    if ($query->rowCount()> 0) {
        $result = $query->fetch();
    
    }
    } catch (\Throwable $th) {
        die("erreur de selection users :".$th->getMessage());
    }
    
return $result;
}


