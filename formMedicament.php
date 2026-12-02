<?php
require_once './Include/Bibliotheque01.inc.php';
require_once './Include/SourceDonnees.inc.php';
?>


<div id="bas"><!-- Conteneur principal de la page -->

  <!-- 1er formulaire : choix de la famille de médicaments -->
    <form id="formListeRecherche" action="index.php?action=47" method="POST">  
        
        <!-- Titre -->
       <h1> Pharmacopée </h1>
  
     
<?php
  // Récupère la liste des familles de médicaments
    $stmt= getChoixFamilleMedicaments();
// Génère une liste déroulante des familles
    // $_POST permet de garder la valeur sélectionnée après env
    echo formSelectDepuisRecordset('famillemedicaments', 'famillemedicaments', 'Famille Medicaments :', $stmt, 1, $_REQUEST['famillemedicaments']);
    '<br/>';
    // Bouton de validation
    echo formInputSubmit('ok');
    // Saut de ligne
    '<br/>';
?>
</form>
 <!-- 2ème formulaire : choix du médicament -->
<form id="formListeRechercheMedicament" action="index.php?action=50" method="POST" >
    
<?php 
// Récupère les médicaments selon la famille choisie
    $stmt = getChoixMedicaments($_REQUEST['famillemedicaments']);
// Génère la liste déroulante des médicaments
    echo formSelectDepuisRecordset('medicaments', 'medicaments', 'Médicaments :', $stmt, 1, $_REQUEST['medicaments']);
    '<br/>';
     // Bouton de validation
    echo formInputSubmit('ok');
    '<br/>';
    
    echo formInputHidden('famillemedicaments', $_REQUEST['famillemedicaments'], 'buttonhidden', );
    // Saut de ligne
    '<br/>';
?>
  
</form>  
 <!-- 3ème formulaire : affichage des informations du médicament -->
<form id="formListeChoixMedicament" >
    <?php
    // Récupère les informations du médicament sélectionné
    $stmt = getMedicament($_REQUEST['medicaments']);
    // Récupère une ligne sous forme de tableau associatif
    $MED_CODE = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Affichage des informations dans des zones de texte en lecture seule
    
    //function formTextArea($label, $nom,$lectureseul, $value, $width, $height, $longmax, $id)
    
    // Nom commercial
    echo formTextArea('NOM COMMERCIAL :', 'MED_NOM', 'true', $MED_CODE['MED_NOM'], 1, 40, 255, 'MED_NOM');
    '<br/>';
     // Composition
    echo formTextArea('COMPOSITION :', 'MED_COMPO', 'true', $MED_CODE['MED_COMPO'], 5, 40, 255, 'MED_COMPO');
    '<br/>';
      // Effets
    echo formTextArea('EFFETS :', 'MED_EFFETS', 'true', $MED_CODE['MED_EFFETS'], 5, 40, 255, 'MED_EFFETS');
    '<br/>';
     // Contre-indications
    echo formTextArea('CONTRE INDICS :', 'MED_CONTREINDIC', 'true', $MED_CODE['MED_CONTREINDIC'], 5, 40, 255, 'MED_CONTREINDIC');
    '<br/>';
  
   
    ?> 
    
 </form>