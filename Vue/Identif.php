<?php

require_once('../Include/Bibliotheque01.inc.php');
require_once('../Include/Securite.inc.php');

$erreur = null;

if (isset($_POST['userID']) && isset($_POST['userPassword'])) {
    
    $user = $_POST['userID'];
    $password = $_POST['userPassword'];
    
    if(valideInfosCompteUtilisateur($user, $password)){
        ouvreSessionUtilisateur($user);
        header('Location: Index.php?action=30');
        exit();
    } else {
        $erreur = 'Uitlisateur et/ou mot de passe invalide(s)';
    }
}
?>
<form id="frmIdentification" action="Index.php?action=20" method="POST" >
    


    <?php
    echo formInputText("Identification : ", "userID", "", 20, 20, 1, "userID", 0,true);
    echo '<br/>';
    echo formInputPassword("Mot de passe : ", "userPassword", "", 20, 20, 2, "userPassword", true);
    echo formInputSubmit("Valider");
    ?>  
 <?php if (!empty($erreur)) : ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur); ?></p>
    <?php endif; ?>
</form>

