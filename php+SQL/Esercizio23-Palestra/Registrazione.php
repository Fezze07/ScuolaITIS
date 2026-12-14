<?php
	/*CISERA FEDERICO 5DIT - 20/01/2026*/
	session_start();
	require_once "Funzioni.php";
	if(isSet($_SESSION["email"])) {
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
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"]));
	$nome=trim($_REQUEST["nome"]);
	$cognome=trim($_REQUEST["cognome"]);
	
	//Verifico
	if($password!=$confermaPassword){
		header("location: Login.php?err=3");
		die();
	}
	
	if(verificaEmail($email)) {
		header("location: Login.php?err=4");
		die();
	}
	
	//Aggiungo un cliente - Livello 1
	aggiungiUtente(1, $email, $password, $nome, $cognome);
	header("location: Login.php");
	die();
?>