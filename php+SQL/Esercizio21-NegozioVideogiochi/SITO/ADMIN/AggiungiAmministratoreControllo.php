<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: AggiungiAmministratore.php?err=2");
        die();
    } 

    //Prendi parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $password=md5(trim($_REQUEST["password"]));
    $confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

    if($password!=$confermaPassword) {
        header("location: AggiungiAmministratore.php?err=3");
        die();
    }

    if(verificaAdmin($nomeUtente)) {
        header("location: AggiungiAmministratore.php?err=4");
        die();
    }

    //Se è tutto giusto, ritona al login
    aggiungiAdmin($nomeUtente, $password);
    header("location: ../HomepageAdmin.php");
    die();
?>