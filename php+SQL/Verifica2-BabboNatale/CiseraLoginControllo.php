<?php
	//Cisera Federico 5DIT 10/12/2025
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	require_once "CiseraFunzioni.php";
	//Prendi parametri
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	$password=md5(trim($_REQUEST["password"])) ?? null;
	$livello=verificaLogin($nomeUtente, $password);
	switch($livello) {
		case -1:
			header("location: CiseraLogin.php?err=1");
			break;
			die();
		case 0:
			header("location: CiseraHomepageBabboNatale.php?nomeUtente=$nomeUtente");
			break;
			die();	
		case 1:
			header("location: CiseraHomepageElfi.php?nomeUtente=$nomeUtente");
			break;
			die();	
	}
?>