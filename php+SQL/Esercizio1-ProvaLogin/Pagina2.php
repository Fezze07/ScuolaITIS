<?php
	//se provo ad accecedere direttamente a Pagina2 devo tornare a Pagina1
	if(isSet($_REQUEST["err"])) {
		header("location: Pagina1.php?err=2");
		die();
	}
	
	$nomeUtente = $_REQUEST["nomeUtente"];
	$password = $_REQUEST["password"];
	
	if($nomeUtente == "Federico" && $password == "password") {
		//devo andare a pagina 3 se è tutto giusto
		header("location: Pagina3.php?nomeUtente=$nomeUtente");
	} else {
		//devo andare a pagina 1 se il nome utente/password sono sbagliati
		header("location: Pagina1.php?err=1");
	}
	die();
	//var_dump($_REQUEST);
?>