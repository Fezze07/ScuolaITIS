<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Pagina Controllo Login
-->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Login.php?err=2");
		die();
	}
	require "Funzioni.php";
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
	$password=md5(trim($_REQUEST["password"]));
	
	//Apro il File Clienti
	$f=apriFile("Clienti.php", "r");
	controllaUtenti($f, $nomeUtente, $password);
	fclose($f);
	
	//Apro il File Amministratori
	$f=apriFile("Amministratori.php", "r");
	controllaUtenti($f, $nomeUtente, $password);
	
	//Se non esiste
	header("location: Login.php?nomeUtente=$nomeUtente&err=1");
	fclose($f);
	die();
?>
