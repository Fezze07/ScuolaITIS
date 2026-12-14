<?php
	/*CISERA FEDERICO 5DIT 01/04/2026*/
    session_start();
    require_once "Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    }
	
	$vecchiaPassword=md5(trim($_REQUEST["vecchiaPassword"]));
	$nuovaPassword=md5(trim($_REQUEST["nuovaPassword"]));
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"]));
	
	//Se la conferma non è uguale
	if($nuovaPassword!=$confermaPassword) {
        header("location: HomepageClienti.php?err=3");
        die();
    }
	
	//Se le password sono uguali (non cambiata)
	if($nuovaPassword==$vecchiaPassword) {
		header("location: HomepageClienti.php?err=5");
        die();
	}
	
	//Ritorna vero se la password è stata cambiata con successo
	if(cambiaPassword($_SESSION["codUtente"], $vecchiaPassword, $nuovaPassword)) {
		header("location: HomepageClienti.php");
        die();
	} else {
		header("location: HomepageClienti.php?err=6");
        die();
	}
?>