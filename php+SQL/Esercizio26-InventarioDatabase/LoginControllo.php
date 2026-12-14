<?php 
    /*
    Cisera Federico 5DIT - 07/04/2026
    */
    session_start();
    require_once "Funzioni.php";
    isSet($_SESSION["nomeUtente"]) ? reindirizzaUtente($_SESSION["nomeUtente"]) : "";
    if(!isSet($_REQUEST["login"])) {
        header("location: Login.php?err=2");
        die();
    }

    //Prendi parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $password=md5(trim($_REQUEST["password"]));

    //Verifico che l'utente esista
    $utente=verificaLogin($nomeUtente, $password);
    if($utente==null) {
        header("location: Login.php?err=1");
        die();
    }

    //Reindirizzamento per tipo
    $_SESSION["nomeUtente"]=$nomeUtente;
    $tipo=$utente["Tipo"];

    if($tipo=="Cliente") {
        header("location: HomepageClienti.php");
    } else {
        header("location: HomepageAdmin.php");
    }

    die();
?>