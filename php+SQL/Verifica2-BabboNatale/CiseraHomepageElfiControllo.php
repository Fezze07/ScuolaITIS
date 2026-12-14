<?php
	//Cisera Federico 5DIT 10/12/2025
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: CiseraLogin.php?err=2");
		die();
	}
	require_once "CiseraFunzioni.php";
	$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
	
	//Aggiungi Bambino 
	if(isSet($_REQUEST["nomeBambino"])) {
		$nomeBambino=trim($_REQUEST["nomeBambino"]);
		if(verificaBambino($nomeBambino)) {
			header("location: CiseraHomepageElfi.php?nomeUtente=$nomeUtente&err=5");
			die();
		}
		aggiungiBambino($nomeBambino);
		header("location: CiseraHomepageElfi.php?nomeUtente=$nomeUtente");
		die();
	}
	
	//Aggiungi Regalo 
	if(isSet($_REQUEST["nomeRegalo"])) {
		$nomeRegalo=trim($_REQUEST["nomeRegalo"]);
		if(verificaRegalo($nomeRegalo)) {
			header("location: CiseraHomepageElfi.php?nomeUtente=$nomeUtente&err=6");
			die();
		}
		aggiungiRegalo($nomeRegalo);
		header("location: CiseraHomepageElfi.php?nomeUtente=$nomeUtente");
		die();
	}
?>