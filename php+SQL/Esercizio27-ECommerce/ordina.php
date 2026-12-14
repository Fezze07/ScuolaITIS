<?php
	require_once "funzioni.php";
	session_start();
	
	if(!isSet($_REQUEST["acquista"])){
		header("location: login.php?err=1");
		session_destroy();
		die();
	}
	
	//Dati
	$data = date("Ymd");
	$codUtente = $_SESSION["user"]["CodUtente"];
	$conn=creaConnessione();
	
	//Crea la query per inserire l'ordine
	$q= "INSERT INTO Ordine(Data, CodUtente) VALUES 
				($data, $codUtente);";
	$conn->query($q);
	$codOrdine = $conn->insert_id;
	
	foreach ($_REQUEST as $campo => $valore) {
		if ($campo != "acquista") {
			$codArticolo = $campo;
			$quantita = $valore;
			
			//Controllo se la quantità è maggiore di 0
			if ($quantita > 0) {
				
				//Inserisco i dettagli dell'ordine
				$q= "INSERT INTO Dettagli_Ordine(CodOrdine, CodArticolo, Quantita) VALUES 
					($codOrdine, $codArticolo, $quantita);";
				$conn->query($q);
			}
		}
	}
	
	header("location: homeUtente.php");
	die();
?>