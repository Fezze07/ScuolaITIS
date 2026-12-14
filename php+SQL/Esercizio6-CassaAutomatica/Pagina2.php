<!-- 
CISERA FEDERICO 5DIT - 15/10/2025

Pagina 2 -> Controllo Login
-->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Pagina1.php?err=2");
		die();
	} else {
		//prendi parametri
		$nomeUtente=$_REQUEST["nomeUtente"];
		$password=$_REQUEST["password"];
		
		if($nomeUtente=="Cisera" && $password=="Password") {
			//giusto
			header("location: Pagina3.php?nomeUtente=$nomeUtente");
			die();
		} else {
			//sbagliato
			header("location: Pagina1.php?err=1");
			die();
		}
	}
?>