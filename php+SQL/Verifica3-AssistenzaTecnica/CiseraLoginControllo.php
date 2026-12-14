<?php
	/*CISERA FEDERICO 5DIT - 04/03/2026*/
	session_start();
	require_once "CiseraFunzioni.php";
	if(isSet($_SESSION["nomeUtente"])) {
		header("location: CiseraHomepageClienti.php");
		die();
	}
	if(!isSet($_REQUEST["login"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	
	//Prendo parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	$password=md5(trim($_REQUEST["password"])) ?? null;
	
	//Controlli
	$livello=verificaLogin($nomeUtente, $password);
	
	//Se è tutto corretto, reindirizzo
	switch($livello) {
		case 0:
			$_SESSION["nomeUtente"]=$nomeUtente;
			header("location: CiseraHomepageTecnici.php");
			die();
			break;
		case 1:
			$_SESSION["nomeUtente"]=$nomeUtente;
			header("location: CiseraHomepageClienti.php");
			die();
			break;	
		default:
			header("location: CiseraLogin.php?err=1");
			die();
			break;	
	}	
?>