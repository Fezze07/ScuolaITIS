<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }

    //Prendi parametri
    $nomeCliente=trim($_REQUEST["nomeCliente"]) ?? "";
    $codiceProdotto=trim($_REQUEST["codiceProdotto"]) ?? "";
    $quantita=trim($_REQUEST["quantita"])+0 ?? 0;

    if(verificaDisponibilita($codiceProdotto, $quantita)) {
        header("location: RegistraVendita.php?err=8");
        die(); 
    }

    //Se è tutto giusto decremento nel DB e stampo scontrino
    registraVendita($codiceProdotto, $quantita);
    stampaScontrino($nomeCliente, $codiceProdotto, $quantita);
    header("location: ../HomepageAdmin.php");
    die();
?>