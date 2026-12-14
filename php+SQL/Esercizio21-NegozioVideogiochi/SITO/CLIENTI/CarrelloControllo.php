<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }

    //Prendi parametri
    $nomeUtente=$_SESSION["nomeUtente"];
    $listaProdotti=$_SESSION["listaProdotti"] ?? array();
    foreach($listaProdotti as $codice => $quantita) {
        
        if(verificaDisponibilita($codice, $quantita)) {
            header("location: CompraProdotto.php?err=8");
            die(); 
        }
        
        //Se è tutto giusto decremento nel DB e stampo scontrino
        registraVendita($codice, $quantita);
        stampaScontrino($nomeUtente, $codice, $quantita); 
    }
    unset($_SESSION["listaProdotti"]);
    header("location: ../HomepageClienti.php");
    die();

?>