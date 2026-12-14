<?php 
    /*
    Cisera Federico 5DIT - 07/04/2026
    */
    session_start();
    require_once "Funzioni.php";
    isSet($_SESSION["nomeUtente"]) ? reindirizzaUtente($_SESSION["nomeUtente"]) : "";
    if(!isSet($_REQUEST["registrazione"])) {
        header("location: Login.php?err=2");
        die();
    }

    //Prendi parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $password=md5(trim($_REQUEST["password"]));
    $confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

    if($password!=$confermaPassword) {
        header("location: Login.php?err=3");
        die();
    }
    
    $res =aggiungiUtente($nomeUtente,$password);
    
    //Nome utente già usato
    if($res==4) {
        header("location: Login.php?err=4");
        die();
    }
    //Problema generico
    if($res!=0) {
        header("location: Login.php?err=9999");
        die();
    }

    //Se è tutto apposto, rimando alla pagina per fare il login
    header("location: Login.php?nomeUtente=$nomeUtente");
    die();
?>