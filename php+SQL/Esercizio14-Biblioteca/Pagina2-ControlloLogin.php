<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 2 - Controllo Login
-->

<?php
	require "Funzioni.php";
	
	if(!isSet($_REQUEST["email"])) {
		header("location: Pagina1-Login.php?err=2");
		die();
	} 
	//Prendi Parametri
	$email=trim($_REQUEST["email"]);
	$password=md5(trim($_REQUEST["password"]));

	//Controllo File Amministratori - Homepage a Pagina 11
	$f=apriFile("Amministratori.php", "r");
	//File, NumPagina dell'Header, Email, Password
	controllaUtenti($f, "11-HomepageAdmin", $email, $password);

	//Controllo File Clienti - Homepage a Pagina 5
	$f=apriFile("Clienti.php", "r");
	controllaUtenti($f, "5-HomepageClienti", $email, $password);
	
	header("location: Pagina1-Login.php?err=1");
	fclose($f);
	die();
	
?>