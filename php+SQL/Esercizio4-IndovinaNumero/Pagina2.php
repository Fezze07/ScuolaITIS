<!-- Cisera Federico 5DIT - 06/10/2025
Gioco dell'Indovina Numero (l'utente sceglie un numero, il programma gli dice se è maggiore, minore o uguale)
Pagina 2 - Controllo Login + Sceglie numero da 0 a 100.  -->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		//Accesso Diretto
		header("location: Pagina1.php?err=2");
		die();
	} else {
		$nomeUtente=$_REQUEST["nomeUtente"];
		$password=$_REQUEST["password"];
		//Federico e pass
		if(($nomeUtente=="Federico") && ($password=="pass")) {
			//giusto - genera numero
			$numGenerato = rand(0,100);
			header("location: Pagina3.php?numGenerato=$numGenerato&nomeUtente=$nomeUtente");
			die();

		} else {
			//sbagliato
			header("location: Pagina1.php?err=1");
			die();
		}
	}
?>