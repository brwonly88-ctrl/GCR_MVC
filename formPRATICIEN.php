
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
    echo formSelectDepuisRecordset('praticien', 'praticien', 'Sélection du Praticien', $stmt, 1, ''); 
    '<br/>';
?>
        <!-- Bouton de validation -->
        <input type="submit" value="Valider"/>
    </form>
     <!-- Deuxième formulaire (vide pour l’instant) 
         Il servira probablement à afficher les informations du praticien sélectionné -->
    <form id="formPraticien">	
    </form>
</div>















