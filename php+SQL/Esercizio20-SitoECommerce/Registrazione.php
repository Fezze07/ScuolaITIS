<?php 
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_REQUEST["registrazione"])) {
		distruggiSessione("Login.php", 2);
	}
	//Prendi Parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
	$password=md5(trim($_REQUEST["password"]));
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"]));
	//Controlli
	if($password!=$confermaPassword) {
		distruggiSessione("Login.php", 3);
	}
	if(verificaUtente($nomeUtente)) {
		distruggiSessione("Login.php", 4);
	}
	//Se è tutto giusto aggiungo
	aggiungiUtente($nomeUtente, $password);
	$_SESSION["nomeUtente"]=$nomeUtente;
	header("location: Login.php");
	die();
?>