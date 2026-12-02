
<div id="bas">
     <!-- Zone principale du contenu -->
    <h2> Praticiens </h2>
     <!-- Formulaire de sélection d’un praticien -->
    <form id="formListeRecherche" action="index.php?action=35" method="POST">
        
<?php
   // Appel de la fonction qui récupère la liste des praticiens depuis la base
    // La fonction retourne un objet PDOStatement (résultat de requête SQL)
    $stmt = getListePraticiens();
    //Génère automatiquement une liste déroulante (select)
    // Paramètres :
    // - id du champ
    // - nom du champ
    // - label affiché
    // - résultat SQL
    // - ordre de tabulation
    // - valeur sélectionnée par défaut (ici vide)
    formSelectDepuisRecordset('praticien', 'praticien', 'Sélection du Praticien', $stmt, 1, '');
?>
        <!-- Bouton de validation -->
        <input type="submit" value="Valider"/>
    </form>
     <!-- Deuxième formulaire (vide pour l’instant) 
         Il servira probablement à afficher les informations du praticien sélectionné -->
    <form id="formPraticien">	
    </form>
</div>


<?php
/*Test
 
    */
    require_once './Include/SourceDonnees.inc.php';
    require_once 'Include/entete.inc.php';

    $sql= "SELECT PRA_NUM,PRA_NOM,PRA_PRENOM FROM PRATICIEN ORDER BY PRA_NOM";
    $pdo= SGBDConnect();
    $stmt=$pdo->query($sql);


if ($stmt->rowCount() > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo 'NUM : ' . $row['PRA_NUM'] . ' - NOM : ' . $row['PRA_NOM'] . ' - PRENOM : ' . $row['PRA_PRENOM'];
        echo '<br>';
    }
} else {
    echo 'Aucun utilisateur trouvé.';
}

  require_once './Include/SourceDonnees.inc.php';
    require_once './Include/Bibliotheque01.inc.php';
    require_once './Include/entete.inc.php';

    $sql = "SELECT PRA_NOM, PRA_PRENOM FROM PRATICIEN";
    $connexion = SGBDConnect();
    $resultset = $connexion->query($sql);

?>

<?php
if ($resultset->rowCount() > 0) {
    echo '<form method="post">
            <select id="lstPrat" name="lstPrat" class="titre">';

    while ($row = $resultset->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="'.$row['PRA_NOM'].'">'.$row['PRA_NOM'].'</option>';
    }

    echo '  </select>
          </form>';
} else {
    echo 'Aucun PRATICIEN trouvé.';
}
?>


<div id="bas">
     <!-- Division principale du contenu -->
    <h2> Praticiens </h2>
     <!-- Formulaire de recherche -->
    <form id="formListeRecherche" action="index.php?action=35" method="POST">
        
<?php
// Récupère la liste complète des praticiens depuis la base de données
    $recordset = getListePraticiens();
    // Génère automatiquement une liste déroulante (select)
    // Paramètres :
    // - nom du champ
    // - id du champ
    // - libellé affiché
    // - recordset (résultat SQL)
    // - colonne affichée
    // - valeur sélectionnée (via l’URL en POST)
    formSelectDepuisRecordset('praticien', 'praticien', 'Sélection du Praticien', $recordset, 1, $_POST["praticien"]);
    
?>
<?php 
      // Récupère les informations du praticien sélectionné
    $recordset2 = getInfosPraticien($_POST["praticien"]);
    
     // Vérifie s'il existe au moins un résultat
    if ($recordset2->rowCount() > 0) {
           // Récupère la ligne sous forme de tableau associatif
            $res = $recordset2->fetch(PDO::FETCH_ASSOC);
            
            // Affiche le numéro du praticien
            formInputText('NUMERO :', 'PRA_NUM', $res['PRA_NUM'], 50, 50, 2, 'PRA_NUM', 1);
            echo '<br/>';
            formInputText('NOM :', 'PRA_NOM', $res['PRA_NOM'], 50, 50, 3, 'PRA_NOM', 1);
            echo '<br/>';
            formInputText('PRENOM :', 'PRA_PRENOM', $res['PRA_PRENOM'], 50, 50, 4, 'PRA_PRENOM', 1);
            echo '<br/>';
            formInputText('CP :', 'PRA_CP', $res['PRA_CP'], 50, 50, 5, 'PRA_CP', 1);
            echo '<br/>';
            formInputText('VILLE :', 'PRA_VILLE', $res['PRA_VILLE'], 50, 50, 5, 'PRA_VILLE', 1);
            echo '<br/>';
            formInputText('COEF. NOTORIETE :', 'PRA_COEF', $res['PRA_COEF'], 50, 50, 5, 'PRA_COEF', 1);
            echo '<br/>';
            formInputText('TYPE PRATICIEN :', 'TP_LIBELLE', $res['TP_LIBELLE'], 50, 50, 5, 'TP_LIBELLE', 1);
            echo '<br/>';
    }
?>
    </form>
</div>

<?php 

function getChoixMedicament(){ 
    try{
        global $pdo;       
        $sql = 'select FM_CODE as ValeurOption, LAB_CODE, MED_NOM as nomOption, MED_CODE'
                . 'from MEDICAMENT'
                . 'inner join FAMILLE_MEDICAMENT pn MEDICAMENT.FM_CODE=FAMILLE_MEDICAMENT.FM_CODE'
                . 'group by FM_CODE';
        $stmt =$pdo->query($sql);
                return $stmt;            
    } catch (Exception $e) {
        echo 'Erreur !: ' . $e->getMessage() . '<br />';
        return null;
}
}

function getChoixFamilleMedicaments(){ 
    try{
        global $pdo;       
        $sql = 'select FM_CODE as ValeurOption, as NomOption, FM_LIBELLE'
                . 'from FAMILLE_MEDICAMENT'
                . 'group by FM_CODE';
        $stmt =$pdo->query($sql);
                return $stmt;            
    } catch (Exception $e) {
        echo 'Erreur !: ' . $e->getMessage() . '<br />';
        return null;
    }
}

function formInputSubit($label, $nom, $value, $id, $index){
        echo '<label for="' . $id . '">' . $label . '</label> ';
        echo '<input type="text"';
        echo ' name="' . $nom . '"';
        echo ' id="' . $id . '"';
        echo ' value="' . $value . '"';
        echo ' tabindex="' . $index . '"';       
    }
    
    function formInputHiden($nom, $value, $id, $label){
        echo '<label for="' . $id . '">' . $label . '</label> ';
        echo '<input type="text"';
        echo ' name="' . $nom . '"';
        echo ' id="' . $id . '"'; 
        echo ' value="' . $value . '"';
    }