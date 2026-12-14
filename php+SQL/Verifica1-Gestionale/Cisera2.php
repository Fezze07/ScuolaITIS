<!-- 
Cisera Federico 5DIT 22/10/2025
Verifica di Informatica 
--->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		//Se non ha nome utente, redirecto a Cisera1
		header("location: Cisera1.php?err=2");
		die();	
	} else {
		//Prendi parametri - Password con MD5
		$nomeUtente=$_REQUEST["nomeUtente"];
		$password=md5(trim($_REQUEST["password"]));
		
		//Controllo 
		if(($nomeUtente=="Cisera") && ($password=="dc647eb65e6711e155375218212b3964")) {
			//Inizializzo il Saldo a 1000 di default
			$saldo=1000;
			header("location: Cisera3.php?nomeUtente=$nomeUtente&saldo=$saldo");
			die();	
		} else {
			header("location: Cisera1.php?err=1");
			die();	
		}
	}
?>