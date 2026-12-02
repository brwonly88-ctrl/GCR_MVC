<?php

/*
 * La fonction génère du html
 * $id
 * $return
 */
    function formSelectDepuisRecordset( $id, $nom, $label, $recordset, $index, $default) {
        // Affiche le label associé au select
        $html = '<label for="' . $id . '">' . $label . '</label> '
         // Ouvre la balise <select> avec ses attributs
        .'<select name="' . $nom . '" id="' . $id . '"'. ' tabindex="' . $index .'">';
        // Vérifie qu'il y a au moins une ligne dans le recordset
        if ($recordset->rowCount() > 0) {
            // Parcourt chaque ligne du résultat sous forme de tableau associatif
            while ($row = $recordset->fetch(PDO::FETCH_ASSOC)) {
                // Si la valeur courante correspond à la valeur par défaut
                if ($default== $row['valeurOption']) {
                    $html .= '<option selected value="' . $row['valeurOption'] . '">' . $row['nomOption'] . '</option>' . "\n";
                } else {
                    $html .= '<option value="' . $row['valeurOption'] . '">' . $row['nomOption'] . '</option>' . "\n";
                }
            }
        }
        // Ferme la balise </select>
        $html .= '</select>';

        return $html;
    }
    /*
 * Fonction : formInputText
 * ------------------------
 * Génère un champ de saisie texte <input type="text">
 *
 * Paramètres :
 * $label    → texte du label
 * $nom      → name du champ (envoyé en POST/GET)
 * $value    → valeur affichée par défaut
 * $taille   → taille visible du champ (size)
 * $longmax  → nombre maximal de caractères (maxlength)
 * $index    → valeur du tabindex
 * $id       → id HTML du champ
 * $readonly → indique si le champ est en lecture seule (1 = oui)
 */
    function formInputText($label, $nom, $value, $taille, $longmax, $index, $id, $readonly, $saisieObligatoire) {
        // Affiche le label
        $html = '<label for="' . $id . '">' . $label . '</label>'
         // Début de la balise input
        .'<input type="text"'
        // Ajout des attributs un par un
        .' name="' . $nom . '"'
        .' id="' . $id . '"'
        .' size="' . $taille . '"'
        .' maxlength="' . $longmax . '"'
        .' value="' . $value . '"'
        .' tabindex="' . $index . '"';
        if ($saisieObligatoire) {
           $html .= 'required="required"';
        // Si readonly = 1, on ajoute l'attribut readonly
        }
        if ($readonly==1) {
        $html .= ' readonly="readonly"';
        }
        // Fermeture de la balise input
       $html .= '/>' . "\n";

       return $html;
    }

// Déclaration de la fonction formInputSubmit
// Cette fonction permet de générer un bouton de type "submit" en HTML
    function formInputSubmit($value){
           // Affiche un champ input de type submit
    // La valeur affichée sur le bouton est définie par le paramètre $value
        $html = '<input type="submit" value="' . $value . '"/>' . "\n";
        return $html;
    }

    // Déclaration de la fonction formInputHidden
// Cette fonction permet de créer un champ caché (input hidden) dans un formulaire
    function formInputHidden($nom,$value,$id){

        $html ='<input type="hidden" id="' . $id .'" '
        .' name=" ' . $nom .'"'
        .' value="' . $value . '" />' . "\n";
        return $html;
    }

    // Déclaration de la fonction formTextArea
// Cette fonction permet de générer une zone de texte (<textarea>) personnalisée
    function formTextArea($label, $nom,$lectureseul, $value, $height,$width , $longmax, $id) {
         // Affiche le label (titre) associé à la zone de texte
        $html = '<label class="titre">'
             . $label .'</label>';
         // Début de la création de la balise <textarea>
        '<textarea id='. $id .'"'
               // Définit le nombre de lignes (hauteur visible)
              .' rows="' . $height.'"'
                  // Définit le nombre de colonnes (largeur visible)
              .' cols="' . $width . '"'
                   // Nom du champ (utilisé pour récupérer la valeur en PHP)
              .' name="' . $nom .'"'
                   // Classe CSS pour le style
              .' class="zone"'
                  // Longueur maximale du texte autorisé
              .' maxlength="' . $longmax .'"'
                // Indique si la zone est en lecture seule
              .'readonly="' . $lectureseul . '">';
           // Valeur affichée par défaut dans la zone de texte
        $html = $value;
         // Fermeture de la balise textarea
        $html = '</textarea>' . "\n";

        return $html;

   }

  function formInputPassword($label, $nom, $value, $taille, $longmax, $index, $id, $saisieObligatoire) {
      $html = '<label for="' . $id . '">' . $label . '</label>'
      .'<input type="password"'
      .' name="' . $nom . '"'
      .' id="' . $id . '"'
      .' maxlength="' . $longmax . '"'
      .' size="' . $taille . '"'
      .' value="' . $value . '"'
      .' tabindex="' . $index . '"';
      if ($saisieObligatoire) {
            $html .= 'required="required"';
        }
      $html .= '/>' . "\n";

      return $html;
  }





 ?>