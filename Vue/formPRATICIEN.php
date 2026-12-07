
<div id="bas">
     <!-- Zone principale du contenu -->
    <h2> Praticiens </h2>
     <!-- Formulaire de sélection d’un praticien -->
    <form id="formListeRecherche" action="index.php?action=35" method="POST">
        
<?php

$choixPraticien = isset($POST_['praticien']) ? $_POST['praticien'] : null;

echo formSelectDepuisRecordset('praticien', 'praticien', 'Sélection du Praticien', $stmtPraticiens, 1, $choixPraticien);
    ?>
    <br/> 
    <?php echo formInputSubmit("Valider"); ?>
    
   </form 
   
   <form id="formPraticien">
       <?php 
       if(isset($infosPraticien)) {
           echo formInputText('NUMERO :', 'PRA_NUM', $infosPraticien['PRA_NUM'], 50, 50, 2, 'PRA_NUM', 1, false);
           echo '<br/>';
           echo formInputText('NOM :', 'PRA_NOM', $infosPraticien['PRA_NOM'], 50, 50, 3, 'PRA_NOM', 1, false);
           echo '<br/>';
           echo formInputText('PRENOM :', 'PRA_PRENOM', $infosPraticien['PRA_PRENOM'], 50, 50, 4, 'PRA_PRENOM', 1, false);
           echo '<br/>';
           echo formInputText('CP :', 'PRA_CP', $infosPraticien['PRA_CP'], 50, 50, 5, 'PRA_CP', 1, false);
           echo '<br/>';
           echo formInputText('VILLE :', 'PRA_VILLE', $infosPraticien['PRA_VILLE'], 50, 50, 6, 'PRA_VILLE', 1, false);
           echo '<br/>';
           echo formInputText('COEF. NOTORIETE :', 'PRA_COEF', $infosPraticien['PRA_COEF'], 50, 50, 7, 'COEF', 1, false);
           echo formInputText('TYPE PRATICIEN :', 'TP_LIBELLE', $infosPraticien['TP_LIBELLE'], 50, 50, 3, 'TP_LIBELLE', 1, false);   
       }
       ?>
   </form>    
</div>   
        















