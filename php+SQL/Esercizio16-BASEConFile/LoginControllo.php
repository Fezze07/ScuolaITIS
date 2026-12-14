<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Controllo Login
-->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Login.php?err=2");
		die();
	}
	require_once "Funzioni.php";
	$nomeUtente=(trim($_REQUEST["nomeUtente"]) ?? null);
	$password=(md5(trim($_REQUEST["password"])) ?? null);
	/* 
	Livello 0 = Cliente
	Livello 1 = Amministratore
	Livello -1 = Non esiste
	*/
	$livello=controlloLogin($nomeUtente, $password, "Clienti.php");
	if($livello==-1) {
		$livello=controlloLogin($nomeUtente, $password, "Amministratori.php");
	}
	//Redirect
	switch($livello) {
		case -1:
			header("location: Login.php?err=1&nomeUtente=$nomeUtente");
			die();
		case 0: 
			header("location: HomepageClienti.php?nomeUtente=$nomeUtente");
			die();
		case 1: 
			header("location: HomepageAdmin.php?nomeUtente=$nomeUtente");
			die();
	}
?>