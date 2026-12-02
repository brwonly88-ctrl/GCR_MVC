<?php

session_start(); 


function valideInfosCompteUtilisateur($user, $password){
   $mdpHash = md5($password);
   
   if (ExisteCompteVisiteur($user, $mdpHash)) {
   return true; 
   }
   else {
       return false;
   }
}

function ouvreSessionUtilisateur($identifiant) {
    $_SESSION['utilId']= $identifiant;
}

function estSessionUtilisateurOuverte() {
    return isset($_SESSION['utilId']);
}

//a131
//u63Yaf 57c67197c0a09b6b6d2a13191172862c
//e10adc3949ba59abbe56e057f20f883e