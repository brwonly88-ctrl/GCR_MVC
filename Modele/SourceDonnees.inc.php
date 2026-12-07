<?php

function SGBDConnect() {
    //Le try/catch permet de gérer les erreurs de connexion à la base de données
    
    try {
        //// Création d’un objet PDO = connexion à la base de données MySQL
        // host = serveur où se trouve la base
        // dbname = nom de la base de données
        // PPEgsb / PPEgsb = identifiant + mot de passe
        
        $connexion = new PDO('mysql:host=localhost;dbname=gsb1_1', 'root', '');
                // Permet de définir l'encodage en UTF-8 pour éviter les bugs d’accents
        $connexion->query('SET NAMES UTF8'); 
         // Active le mode "exception" : si une erreur SQL arrive, PHP déclenche une exception
        // (plus propre que de laisser l’erreur passer silencieusement)
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          // Si tout s'est bien passé, on retourne l'objet PDO (la connexion)
        return $connexion;
        
    } catch (PDOException $e) { 
            // Si une erreur arrive (ex : mauvais mot de passe, serveur indisponible, base inexistante),
        // on affiche le message d’erreur
        echo 'Erreur !: ' . $e->getMessage() . '<br />'; 
        // Et on retourne null pour dire que la connexion a échouer
        return null;
    } 
}
//On récupère une connexion à la base de données grâce à la fonction SGBDConnect()
$pdo = SGBDConnect();

function getListePraticiens() {
    try {
        // On indique qu’on veut utiliser la variable $pdo qui est en dehors de la fonction
        // (sinon elle ne serait pas reconnue à l'intérieur)
        global $pdo;
        // Requête SQL :
        // - PRA_NUM est récupéré et renommé en "valeurOption" (utile pour value dans une <option>)
        // - On concatène le nom + prénom pour créer un texte lisible (utile pour afficher dans la liste)
        // - On trie par nomOption (ordre alphabétique)
        $sql = "SELECT PRA_NUM as valeurOption, "
                . "concat(PRA_NOM, ' ' ,PRA_PRENOM) as nomOption FROM PRATICIEN "
                . "order by nomOption";
          // Exécution de la requête SQL
        // query() est utilisé car il n'y a pas de paramètres dans la requête
        $stmt = $pdo->query($sql);
         // On retourne le résultat de la requête (objet PDOStatement)
        // Il pourra être parcouru avec fetch() ou foreach
        return $stmt;
    } catch (PDOException $e) { 
        // Si une erreur survient (ex : problème SQL, problème de connexion, etc.)
        // on affiche le message d'erreur
        echo 'Erreur !: ' . $e->getMessage() . '<br />'; 
         // On retourne null pour signaler que la fonction a échoué
        return null;
    } 
}

function getInfosPraticien($pra_num) {
    try {
        // On récupère la connexion PDO déclarée en dehors de la fonction
        global $pdo;
            // Requête SQL :
        // - Sélectionne les informations principales du praticien (numéro, nom, prénom, adresse, code postal, ville)
        // - Fait une jointure avec la table TYPE_PRATICIEN pour récupérer le type du praticien
        // - Filtre les résultats en fonction du numéro du praticien passé en paramètre ($PRA_NUM)
        // - Trie les résultats par numéro de praticien
        $sql = 'select * from praticien'
        . ' inner join type_praticien on praticien.tp_code=type_praticien.tp_code'
        . ' where pra_num=' . $pra_num;
           // Exécution de la requête SQL (retourne un objet PDOStatement)
        $stmt = $pdo->query($sql);
         // On retourne le résultat pour pouvoir le parcourir ensuite (fetch, foreach...)
        return $stmt;
    } catch (PDOException $e) { 
        // Si une erreur survient (requête incorrecte, problème de connexion, etc.),
           // on affiche le message d'erreu
        echo 'Erreur !: ' . $e->getMessage() . '<br />'; 
         // On retourne null pour signaler que la fonction n'a pas fonctionné
        return null;
    } 
}

// Déclaration de la fonction getChoixFamilleMedicaments
// Cette fonction permet de récupérer la liste des familles de médicaments depuis la base de données
function getChoixFamilleMedicaments(){ 
    try{
        // Utilisation de la variable globale $pdo pour se connecter à la base de données
        global $pdo;
         // Requête SQL :
        // - FM_CODE devient "valeurOption" (valeur du select)
        // - FM_LIBELLE devient "nomOption" (texte affiché)
        // - Les résultats sont triés par nomOption
        $sql = ' select FM_CODE as valeurOption, FM_LIBELLE as nomOption  '
                . ' from FAMILLE_MEDICAMENT'
                . ' order by nomOption';
             // Exécution de la requête
        $stmt =$pdo->query($sql);
         // Retourne le résultat de la requête (un objet PDOStatement)
        return $stmt;            
    } catch (PDOException $e) {
        // En cas d’erreur, affiche le message d’erreur
        echo 'Erreur !: ' . $e->getMessage() . '<br />';
        // Retourne null pour indiquer un échec
        return null;
    }
}

// Déclaration de la fonction getChoixMedicaments
// Cette fonction permet de récupérer les médicaments d'une famille donnée
function getChoixMedicaments($FAM_CODE){ 
    try{
        
        // Utilisation de la connexion à la base de données
        global $pdo;
         // Requête SQL :
        // - MED_NOM devient "nomOption" (texte affiché)
        // - MED_CODE devient "valeurOption" (valeur du select)
        // - On filtre les médicaments selon le code de la famille ($FAM_CODE)
        $sql = 'select MED_NOM as nomOption, MED_CODE as valeurOption'
                . ' from MEDICAMENT'
                . ' where FM_CODE =\'' . $FAM_CODE . '\'';
          // Exécution de la requête
        $stmt = $pdo->query($sql);
        // Retourne le résultat (objet PDOStatement)
        return $stmt;            
    } catch (PDOException $e) {
               // En cas d’erreur, affiche le message
        echo 'Erreur !: ' . $e->getMessage() . '<br />';
         // Retourne null pour indiquer un problème
        return null;
    }
}
// Déclaration de la fonction getMedicament
// Cette fonction permet de récupérer les informations d’un médicament précis grâce à son code
function getMedicament($MED_CODE){
    try{
        // Utilisation de la connexion à la base de données
        global $pdo;
           // Requête SQL :
        // - Sélectionne toutes les colonnes (*) de la table MEDICAMENT
        // - Filtre sur le code du médicament ($MED_CODE)
        $sql= 'select *'
                . ' FROM MEDICAMENT'
                . ' where MED_CODE=\''. $MED_CODE. '\'';
             // Exécution de la requête
        $stmt = $pdo->query($sql);
        // Retourne le résultat (objet PDOStatement)
        return $stmt;
    } catch (PDOException $e) {
         // En cas d’erreur, affiche le message d’erreur
        echo 'Erreur !: ' .$e->getMessage() . '<br />';
           // Retourne null pour indiquer un échec
        return null;

    }
}

function ExisteCompteVisiteur($user,$password) {
   
        global $pdo;
        
        $sql = ' SELECT VIS_CODE, VIS_PASSE'
                . ' FROM VISITEUR'
                . ' WHERE VIS_CODE = :user AND VIS_PASSE = :pass';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user' => $user,
            ':pass' => $password
        ]);
        
        if ($stmt->rowCount() > 0) {
            return true;
    }  else {
        return false;
    }       
                            
}