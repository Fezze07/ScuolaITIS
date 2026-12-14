<!--Cisera Federico 5DIT - 03/10/2025
Pagina 4 - Controllo Dati -->


<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Pagina1.php?err=2");
		die();
	} else {
		$nomeUtente=$_REQUEST["nomeUtente"];		
		$numeroUtente=$_REQUEST["numero"];
		$sceltaUtente=$_REQUEST["gioco"];
		//Controllo Scelta
		if($sceltaUtente=="pari") {
			$sceltaCPU="dispari";
		} else {
			$sceltaCPU="pari";
		}
		//Controllo Numero
		if($numeroUtente>=1 && $numeroUtente<=5) {
			$numeroCPU=rand(1,5);
		} else {
			header("location: Pagina1.php?err=3");
			die();
		}
		//Controllo Somma
		$somma=$numeroUtente+$numeroCPU;
		if(($somma%2)==1) {
			//Dispari
			if($sceltaUtente=="dispari") {
				$risultato="vintooo!!";
				header("location: Pagina5.php?nomeUtente=$nomeUtente&sceltaUtente=$sceltaUtente&sceltaCPU=$sceltaCPU&numeroUtente=$numeroUtente&numeroCPU=$numeroCPU&risultato=$risultato");
				die();
			} else {
				$risultato="perso...";
				header("location: Pagina5.php?nomeUtente=$nomeUtente&sceltaUtente=$sceltaUtente&sceltaCPU=$sceltaCPU&numeroUtente=$numeroUtente&numeroCPU=$numeroCPU&risultato=$risultato");
				die();
			}
		} else {
			//Pari
			if($sceltaUtente=="vintooo!!") {
				$risultato="Hai vintooooo!!";
				header("location: Pagina5.php?nomeUtente=$nomeUtente&sceltaUtente=$sceltaUtente&sceltaCPU=$sceltaCPU&numeroUtente=$numeroUtente&numeroCPU=$numeroCPU&risultato=$risultato");
				die();
			} else {
				$risultato="perso...";
				header("location: Pagina5.php?nomeUtente=$nomeUtente&sceltaUtente=$sceltaUtente&sceltaCPU=$sceltaCPU&numeroUtente=$numeroUtente&numeroCPU=$numeroCPU&risultato=$risultato");
				die();
			}
		}
	} 
?>