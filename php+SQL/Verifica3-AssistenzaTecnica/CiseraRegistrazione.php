<?php
	/*CISERA FEDERICO 5DIT - 04/03/2026*/
	session_start();
	require_once "CiseraFunzioni.php";
	if(isSet($_SESSION["nomeUtente"])) {
		header("location: CiseraHomepageClienti.php");
		die();
	}
	if(!isSet($_REQUEST["registrazione"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	
	//Prendo parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	$password=md5(trim($_REQUEST["password"])) ?? null;
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"])) ?? null;
	
	//Controlli
	if($password!=$confermaPassword) {
		header("location: CiseraLogin.php?err=3");
		die();
	}
	
	if(verificaUtente($nomeUtente)) {
		header("location: CiseraLogin.php?err=4");
		die();
	}
	
	//Se è tutto corretto, scrivo nel db
	aggiungiUtente($nomeUtente, $password, 1);
	header("location: CiseraLogin.php");
	die();
?>

