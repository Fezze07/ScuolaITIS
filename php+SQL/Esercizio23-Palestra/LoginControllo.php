<?php
	/*CISERA FEDERICO 5DIT - 20/01/2026*/
	session_start();
	require_once "Funzioni.php";
	if(isSet($_SESSION["email"])) {
		$email=$_SESSION["email"];
		$livello=trovaLivelloUtente($email);
		redirectUtente($livello);
	}
	if(!isSet($_REQUEST["email"])) {
		header("location: Login.php?err=2");
		die();
	}
	//Prendi parametri
	$email=trim($_REQUEST["email"]);
	$password=md5(trim($_REQUEST["password"]));
	
	//Verifico Utente
	$livello=verificaLogin($email, $password);
	if($livello!=-1) 
		$_SESSION["email"]=$email;
	redirectUtente($livello);
?>