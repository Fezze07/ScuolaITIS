<?php 
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_REQUEST["login"])) {
		distruggiSessione("Login.php", 2);
	}
	//Prendi Parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
	$password=md5(trim($_REQUEST["password"]));
	//Controlli
	if(verificaLogin($nomeUtente, $password)) {
		distruggiSessione("Login.php", 1);
	}
	//Se è tutto giusto vado all'homepage
	$_SESSION["nomeUtente"]=$nomeUtente;
	header("location: HomepageClienti.php");
	die();
?>