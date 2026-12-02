<!-- Conteneur principal de la partie basse de la page -->
<div id="bas">
    <!-- Début du formulaire -->
    <!-- action : redirige vers index.php avec l’action 47 -->
    <!-- method POST : envoie les données de façon sécurisée -->
    <form id ="formListeRecherche" action="index.php?action=47" method="POST">
           <!-- Titre de la page -->
      <h1> Page Medicament </h1>
<?php
// Appel de la fonction qui récupère la liste des familles de médicaments
$stmt = getChoixFamilleMedicaments();
// Génère une liste déroulante (<select>) à partir du résultat de la requête
// Paramètres :
// - nom du champ
// - id du champ
// - label affiché
// - données (PDOStatement)
// - taille (1 = liste déroulante simple)
// - valeur sélectionnée par défaut (vide ici)
 echo formSelectDepuisRecordset('famillemedicaments', 'famillemedicaments', 'Sélection du Choix de la famille du Médicaments :', $stmt, 1, '');
 '<br/>';
 // Génère un bouton de validation du formulaire
 echo formInputSubmit('ok');
 '<br/>';
 ?>
       <!-- Fin du formulaire -->
    </form>
</div>


