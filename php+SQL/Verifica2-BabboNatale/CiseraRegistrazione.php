<?php
	//Cisera Federico 5DIT 10/12/2025
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	require_once "CiseraFunzioni.php";
	//Prendi parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	$password=md5(trim($_REQUEST["password"])) ?? null;
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"])) ?? null;
	//Controllo che le password corrispondano
	if($password!=$confermaPassword) {
		header("location: CiseraLogin.php?err=3");
		die();
	}
	//Verifico che il nome utente non esista già
	if(verificaUtente($nomeUtente)) {
		header("location: CiseraLogin.php?err=4");
		die();
	}
	//Se è tutto giusto, faccio la registrazione (nomeUtente#Password#Livello=1)
	$f=apriFile("CiseraUtenti.php", "a");
	$testo="\n$nomeUtente#$password#1";
	fwrite($f, $testo);
	fclose($f);
	header("location: CiseraLogin.php");
	die();
?>