<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Controllo Login
-->

<?php
	//Controllo Pulsante Login
	if(!isSet($_REQUEST["login"])) {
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
	/* 
	Livello 0 = Cliente
	Livello -1 = Non esiste
	*/
	$livello=controlloLogin($nomeUtente, $password);
	//Redirect
	if($livello==-1) {
		header("location: Login.php?err=1");
		die();
	}
	//Se è giusto;
	header("location: HomepageClienti.php");
	die();
?>