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
	$confermaPassword=(md5(trim($_REQUEST["confermaPassword"])) ?? null);
	
	//Verifica che la conferma e la password siano uguali
	if($password!=$confermaPassword) {
		header("location: Login.php?err=3&nomeUtente=$nomeUtente");
		die();
	}
	//Verifica se il nome utente esiste (0 => NON esiste, -1 => esiste)
	$verifica=verificaUtente($nomeUtente);
	if($verifica==-1) {
		header("location: Login.php?err=4&nomeUtente=$nomeUtente");
		die();
	} 
	
	//Aggiungo al File Clienti.php
	$f=apriFile("Clienti.php", "a");
	//File, Nome Utente, Password, Livello
	aggiungiUtente($f, $nomeUtente, $password, 0);
	
	header("location: Login.php?nomeUtente=$nomeUtente");
	die();
?>