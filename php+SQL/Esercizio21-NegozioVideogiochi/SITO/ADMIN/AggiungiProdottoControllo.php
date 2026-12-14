<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }

    //Prendi parametri
    $nome=trim($_REQUEST["nome"]) ?? "";
	$nome=sostituisciCarattere($nome, " ", "_");
    $codice=trim($_REQUEST["codice"]) ?? "";
    $prezzo=trim($_REQUEST["prezzo"])+0 ?? 0;
    $quantita=trim($_REQUEST["quantita"])+0 ?? 0;
    $tipo=$_SESSION["tipo"];
    $parametro1=$_REQUEST["parametro1"] ?? "";
    if(!is_array($parametro1)) $parametro1=trim($parametro1);
    $parametro2=$_REQUEST["parametro2"] ?? array();
    if(!is_array($parametro2)) $parametro2=[$parametro2];

    //Controllo che il codice non esista già
    if(verificaCodiceProdotto($codice)) {
        header("location: AggiungiProdotto.php?err=5");
        die(); 
    }

    //Controllo che non siano vuoti
    if(is_array($parametro1)) {
        if(count($parametro1)==0) {
            header("location: AggiungiProdotto.php?err=11");
            die();
        }
    } else {
        if($parametro1=="") {
            header("location: AggiungiProdotto.php?err=11");
            die();
        }
    }
    if(count($parametro2)==0) {
        header("location: AggiungiProdotto.php?err=11");
        die();
    }
    
    //Distinzione per tipo per capire i tag e i parametri da rispettare
    switch($tipo) {
        // --- FISICO ---
        case 1:
            $validi1=prendiConsoleValide();
            $validi2=prendiTagValidi();
            // Filtra parametro1 (console)
            if(!is_array($parametro1)) $parametro1=[$parametro1];
            $parametro1Filtrato=filtraArrayValido($parametro1, $validi1);
            if(count($parametro1Filtrato)==0){
                header("location: AggiungiProdotto.php?err=12");
                die();
            }
            $parametro1=trovaN($parametro1Filtrato);
            // Filtra parametro2 (tag)
            if(!is_array($parametro2)) $parametro2=[$parametro2];
            $parametro2Filtrato=filtraArrayValido($parametro2, $validi2);
            if(count($parametro2Filtrato)==0){
                header("location: AggiungiProdotto.php?err=12");
                die();
            }
            $parametro2=trovaN($parametro2Filtrato);
            break;
        // --- DIGITALE ---
        case 2:
            $validi2=prendiStoreValidi();
            $parametro1=trim($parametro1)+0;
            // Filtra parametro2 (piattaforme)
            if(!is_array($parametro2)) $parametro2=[$parametro2];
            $parametro2Filtrato=filtraArrayValido($parametro2, $validi2);
            if(count($parametro2Filtrato)==0){
                header("location: AggiungiProdotto.php?err=12");
                die();
            }
            $parametro2=trovaN($parametro2Filtrato);
            break;
        // --- ACCESSORIO ---
        case 3:
            $validi2=prendiConsoleValide();
            // Filtra parametro2 (console compatibili)
            if(!is_array($parametro2)) $parametro2=[$parametro2];
            $parametro2Filtrato=filtraArrayValido($parametro2, $validi2);
            if(count($parametro2Filtrato)==0){
                header("location: AggiungiProdotto.php?err=12");
                die();
            }
            $parametro2=trovaN($parametro2Filtrato);
            break;
    }

    //Se è tutto giusto metto nel DB
    aggiungiProdotto($tipo, $nome, $codice, $prezzo, $quantita, $parametro1, $parametro2);
    unset($_SESSION["tipo"]);
    header("location: ../HomepageAdmin.php");
    die();
?>