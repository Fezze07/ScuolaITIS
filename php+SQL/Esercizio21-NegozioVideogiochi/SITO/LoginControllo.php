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
    $nomeUtente=trim($_REQUEST["nomeUtente"]) ?? "";
    $password=md5(trim($_REQUEST["password"])) ?? "";

    $livello=verificaLogin($nomeUtente, $password);
    switch($livello) {
        case 0:
            $_SESSION["nomeUtente"]=$nomeUtente;
            header("location: HomepageClienti.php");
            die();
        case 1:
            $_SESSION["nomeUtente"]=$nomeUtente;
            header("location: HomepageAdmin.php");
            die(); 
        default:
            header("location: Login.php?err=1");
            die();
    }
?>