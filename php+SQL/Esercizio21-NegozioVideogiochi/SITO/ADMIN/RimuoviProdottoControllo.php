<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }

    //Prendi parametri
    $prodotti=$_REQUEST["prodotti"] ?? array();
    if(count($prodotti)==0) {
        header("location: RimuoviProdotto.php?err=7");
        die();
    }

    //Se è tutto giusto rimuovo dal DB
    foreach($prodotti as $indice => $codice) {
        eliminaProdotto($codice);
    }
    header("location: ../HomepageAdmin.php");
    die();
?>