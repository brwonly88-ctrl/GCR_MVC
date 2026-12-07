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
    echo formSelectDepuisRecordset('praticien', 'praticien', 'Sélection du Praticien', $recordset, 1, $_POST["praticien"]);
    '<br/>';
    
?>
         <!-- Bouton de validation -->
        <input type="submit" value="Valider"/>
    </form>
    <form id="formPraticien">
<?php 
      // Récupère les informations du praticien sélectionné
    $recordset2 = getInfosPraticien($_POST["praticien"]);
    
     // Vérifie s'il existe au moins un résultat
    if ($recordset2->rowCount() > 0) {
           // Récupère la ligne sous forme de tableau associatif
            $res = $recordset2->fetch(PDO::FETCH_ASSOC);
            
            // Affiche le numéro du praticien
            echo formInputText('NUMERO :', 'PRA_NUM', $res['PRA_NUM'], 50, 50, 2, 'PRA_NUM', 1,'true');
            echo '<br/>';
            echo formInputText('NOM :', 'PRA_NOM', $res['PRA_NOM'], 50, 50, 3, 'PRA_NOM', 1, 'true');
            echo '<br/>';
            echo formInputText('PRENOM :', 'PRA_PRENOM', $res['PRA_PRENOM'], 50, 50, 5, 'PRA_PRENOM', 1,'true');
            echo '<br/>';
            echo formInputText('CP :', 'PRA_CP', $res['PRA_CP'], 50, 50, 6, 'PRA_CP', 1, 'true');
            echo '<br/>';
            echo formInputText('VILLE :', 'PRA_VILLE', $res['PRA_VILLE'], 50, 50, 5, 'PRA_VILLE', 1,'true');
            echo '<br/>';
            echo formInputText('COEF. NOTORIETE :', 'PRA_COEF', $res['PRA_COEF'], 50, 50, 7, 'PRA_COEF', 1,'true');
            echo '<br/>';
            echo formInputText('TYPE PRATICIEN :', 'TP_LIBELLE', $res['TP_LIBELLE'], 50, 50, 8, 'TP_LIBELLE', 1, 'true');
            echo '<br/>';
    }
?>
    </form>
</div>

