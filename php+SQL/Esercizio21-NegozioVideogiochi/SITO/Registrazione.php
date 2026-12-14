<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "Funzioni.php";
    isSet($_SESSION["nomeUtente"]) ? header("location: HomepageClienti.php") : "";
    if(!isSet($_REQUEST["nomeUtente"])) {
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

    if(verificaUtente($nomeUtente)) {
        header("location: Login.php?err=4");
        die();
    }

    //Se è tutto giusto, ritona al login
    aggiungiUtente($nomeUtente, $password);
    header("location: Login.php?nomeUtente=$nomeUtente");
    die();
?>