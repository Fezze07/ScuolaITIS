<?php
	session_start();
	require_once "Funzioni.php";
	
	if(!isSet($_REQUEST["prenota"])) {
		header("location: index.php?msg=2");
		die();
	}
	
	//Prendo i dati del form
	//Sono salvati in un array con ([CodVolo] => quantita), ([..] => ..)
	$emailUtente = $_REQUEST["email"];
	$prenotato = false; 
	
	foreach($_REQUEST as $codVolo => $quantita) {
		if($codVolo != "prenota"  && $codVolo != "email") {
			
			//Controllo che la quantita sia valida
			if($quantita != 0) {
				$codErrore = prenotaVolo($emailUtente, $codVolo, $quantita);
				if($codErrore!= 0 ) {
					header("location: index.php?msg=$codErrore");
					die();
				}
				$prenotato = true;
			}
		}
	}
	
	//Nel caso in cui l'utente non abbia mai selezionato un biglietto
	if(!$prenotato) {
		header("location: index.php?msg=3");
		die();
	}
	
	header("location: index.php?msg=101");
	die();
?>