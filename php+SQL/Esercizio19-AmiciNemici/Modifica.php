<?php
	//CISERA FEDERICO 5DIT -05/12/2025
	if((!isSet($_REQUEST["submitAmico"])) && (!isSet($_REQUEST["submitNemico"])) && 
		(!isSet($_REQUEST["submitPace"])) && (!isSet($_REQUEST["submitLitiga"]))) {
		header("location: Home.php?err=2");
		die();
	}
	session_start();
	require_once "Funzioni.php";
	
	//AMICO = 0, NEMICO = 1
	if(isSet($_REQUEST["submitAmico"])) {
		$nome=trim($_REQUEST["nome"]) ?? null;
		$_SESSION["nome"]=$nome;
		if((esiste($nome))) {
			header("location: Home.php?err=1");
			die();
		}
		aggiungiPersona(0);
	}
	
	if(isSet($_REQUEST["submitNemico"])) {
		$nome=trim($_REQUEST["nome"]) ?? null;
		$_SESSION["nome"]=$nome;
		if((esiste($nome))) {
			header("location: Home.php?err=1");
			die();
		}
		aggiungiPersona(1);
	}
	
	if(isSet($_REQUEST["submitPace"])) {
		$nome=trim($_REQUEST["pace"]) ?? null;
		$_SESSION["nome"]=$nome;
		cambiaAmicizia(0);
	}
	
	if(isSet($_REQUEST["submitLitiga"])) {
		$nome=trim($_REQUEST["litiga"]) ?? null;
		$_SESSION["nome"]=$nome;
		cambiaAmicizia(1);
	}
	header("location: Home.php");
	die();
?>