<!-- Cisera Federico 5DIT - 06/10/2025
Gioco dell'Indovina Numero (l'utente sceglie un numero, il programma gli dice se è maggiore, minore o uguale)
Pagina 4 - Controllo Numero Indovinato  -->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		//Accesso Diretto
		header("location: Pagina1.php?err=2");
		die();
	} else {
		$nomeUtente=$_REQUEST["nomeUtente"];
		$numGenerato=$_REQUEST["numGenerato"]+0;
		$numIndovinato=$_REQUEST["numIndovinato"]+0;
		$numTentativi=$_REQUEST["numTentativi"]+0;
		echo "ciao";
		//Controllo Numero
		if($numGenerato==$numIndovinato) {
			//Numero Giusto
			header("location: Pagina5.php?nomeUtente=$nomeUtente&numTentativi=$numTentativi");
			die();
		} else {
			if($numIndovinato>$numGenerato) {
				//Numero Maggiore - CODICE 3
				$numTentativi=$numTentativi+1;
				header("location: Pagina3.php?nomeUtente=$nomeUtente&numTentativi=$numTentativi&numGenerato=$numGenerato&err=3");
				die();
			} else {
				if($numIndovinato<$numGenerato) {
					//Numero Minore - CODICE 4
					$numTentativi=$numTentativi+1;
					header("location: Pagina3.php?nomeUtente=$nomeUtente&numTentativi=$numTentativi&numGenerato=$numGenerato&err=4");
					die();	
				}
			}	
		}
	}	
?>