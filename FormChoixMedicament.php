<!-- Conteneur principal -->
<div id="bas">
    <!-- 1er formulaire : choix de la famille de médicaments -->
    <form id="formListeRecherche" action="index.php?action=47" method="POST">
        <!-- Titres de la page -->
        <h1> Pharmacopée </h1>
        <h2> Page Medicament </h2>
        <!-- comment -->


<?php
// Récupère la liste des familles de médicaments depuis la base de données
    $stmt= getChoixFamilleMedicaments();
// Génère une liste déroulante des familles
    // $_POST['famillemedicaments'] permet de garder la valeur sélectionnée après envoi
    echo formSelectDepuisRecordset('famillemedicaments', 'famillemedicaments', 'Famille Medicaments :', $stmt, 1, $_REQUEST['famillemedicaments']);
    '<br/>';
    // Bouton de validation du formulaire
    echo formInputSubmit('ok');
    // Saut de ligne pour l'affichage
    '<br/>';
?>
</form>
<!-- 2ème formulaire : choix du médicament en fonction de la famille -->
    <form id="formListeRechercheMedicament" action="index.php?action=50" method="POST" >
    
<?php 
 // Récupère les médicaments correspondant à la famille choisie
    // $_REQUEST permet de récupérer la valeur envoyée (POST)
    $stmt = getChoixMedicaments($_REQUEST['famillemedicaments']);
    // Champ caché pour conserver la famille sélectionnée lors de l’envoi du 2ème formulaire
    echo formInputHidden('famillemedicaments', $_REQUEST['famillemedicaments'],'buttonhidden');
    '<br/>';
      // Génère la liste déroulante des médicaments
    echo formSelectDepuisRecordset('medicaments', 'medicaments', 'Médicaments :', $stmt, 1, '');
    '<br/>';
      // Bouton de validation
    echo formInputSubmit('ok');
     // Saut de ligne
    '<br/>';
?>
  
</form>  
</div>
