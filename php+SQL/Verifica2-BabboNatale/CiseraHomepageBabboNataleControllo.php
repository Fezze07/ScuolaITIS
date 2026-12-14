<?php
	//Cisera Federico 5DIT 10/12/2025
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	require_once "CiseraFunzioni.php";
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	
	//Assegna Regalo 
	$bambino=trim($_REQUEST["scegliBambino"]) ?? null;
	$regalo=trim($_REQUEST["scegliRegalo"]) ?? null;
	assegnaRegalo($bambino, $regalo);
	header("location: CiseraHomepageBabboNatale.php?nomeUtente=$nomeUtente");
	die();
?>