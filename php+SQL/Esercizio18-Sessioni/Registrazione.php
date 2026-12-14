<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Controllo Login
-->

<?php
	//Controllo Pulsante Login
	if(!isSet($_REQUEST["registrazione"])) {
		session_destroy();
		header("location: Login.php?err=2");
		die();
	}
	//Controllo Sessione
	if(isSet($_SESSION["utente"]["nomeUtente"])) {
		header("location: HomepageClienti.php");
		die();
	}
	//Avvio Sessione
	session_start();
	
	require_once "Funzioni.php";
	$nomeUtente=(trim($_REQUEST["nomeUtente"])) ?? null;
	$password=(md5(trim($_REQUEST["password"]))) ?? null;
	$confermaPassword=(md5(trim($_REQUEST["confermaPassword"]))) ?? null;
	
	//Verifica che la conferma e la password siano uguali
	if($password!=$confermaPassword) {
		header("location: Login.php?err=3");
		die();
	}
	//Verifica se il nome utente esiste (0 => NON esiste, -1 => esiste)
	if(verificaUtente($nomeUtente)==-1) {
		header("location: Login.php?err=4");
		die();
	} 
	
	//Aggiungo al File Clienti.php
	$f=apriFile("Clienti.php", "a");
	//File, Nome Utente, Password, Livello
	aggiungiUtente($f, $nomeUtente, $password, 0);
	header("location: Login.php");
	die();
?>