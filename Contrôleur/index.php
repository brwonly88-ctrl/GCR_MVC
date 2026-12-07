<?php

// Inclusion de l’en-tête de la page (header HTML commun)
// Inclusion du fichier de connexion / accès aux données (BDD)
require_once('../Modele/SourceDonnees.inc.php');
// Inclusion d’une bibliothèque de fonctions (fonctions personnalisées)
require_once('../Include/Bibliotheque01.inc.php');
require_once('../Include/Securite.inc.php');

if (!isset($_REQUEST ['action'])) {
    $_REQUEST ['action'] = 20;
}

if($_REQUEST['action'] != 20  && !estSessionUtilisateurOuverte()){
        header('Location: index.php?action=20');
        exit();
    }


switch ($_REQUEST['action']) {
    case 20 :
        require_once ('../Include/entete2.inc.php');
        require_once '../Vue/Identif.php';
        break;
    //case 25 : 
        //require_once './Include/entete.inc.php';
        //require_once './Include/pied.inc.php';
        
    case 30 :
        require_once('../Include/entete.inc.php');
        $stmtPraticiens = getListePraticiens();
        require_once('../Vue/formPRATICIEN.php');
        break;
    case 35 :
        require_once('../Include/entete.inc.php');
        $stmtPraticiens = getListePraticiens();
        $infosPraticien = null;
        if (isset($_POST['praticien'])) {
            $choixPraticien = $_POST['praticien'];
            $stmtInfos = getInfosPraticien($choixPraticien);
            if($stmtInfos->rowCount() > 0) {
                $infosPraticien = $stmtInfos->fetch(PDO::FETCH_ASSOC);
            }
        }
        require_once('../Vue/formPRATICIEN.php');
        break;
}

//require_once './Include/pied.inc.php';

?>
