<?php
	/*CISERA FEDERICO 5DIT - 04/03/2026*/
	session_start();
	require_once "CiseraFunzioni.php";
	if(!isSet($_REQUEST["richiedi"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	
	//Prendo parametri
	$descrizione=trim($_REQUEST["descrizione"]) ?? null;
	$nomeUtente=$_SESSION["nomeUtente"];
	
	//Aggiungo la richiesta nel DB
	aggiungiRichiesta($nomeUtente, $descrizione);
	header("location: CiseraHomepageClienti.php");
	die();
?>

