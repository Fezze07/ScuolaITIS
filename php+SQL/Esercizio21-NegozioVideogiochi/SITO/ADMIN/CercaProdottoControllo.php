<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }

    //Prendi parametri
    if(isSet($_REQUEST["codiceProdotto"])) {
        $codiceProdotto=trim($_REQUEST["codiceProdotto"]) ?? "";
        $risultato=cercaPerCodice($codiceProdotto);
        
    }

    if(isSet($_REQUEST["nomeProdotto"])) {
        $nomeProdotto=trim($_REQUEST["nomeProdotto"]) ?? "";
        $nomeProdotto=sostituisciCarattere($nomeProdotto, " ", "_");
        $risultato=cercaPerNome($nomeProdotto);
    }

    if(count($risultato)==0) {
        header("location: CercaProdotto.php?err=10");
        die();
    }
    $_SESSION["risultato"]=$risultato;
    header("location: CercaProdotto.php");
    die();
?>