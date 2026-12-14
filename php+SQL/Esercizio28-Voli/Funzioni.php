<?php

	function creaConnessione() {
		$host = "172.16.16.5";
		$user = "federico.cisera";
		$password = "bzPOmz0GBJ6u";
		$db = "federicocisera_db";
		$conn = new mysqli($host, $user, $password, $db);
		return $conn;
	}
	
	function stampaMessaggio($msg) {
		switch($msg) {
			case 2:
				echo "<p class=error>[$msg] Errore di accesso";
				break;
			case 3:
				echo "<p class=error>[$msg] Non hai selezionato nessun biglietto";
				break;	
			case 100:
				echo "<p class=success>[$msg] Logout effettuato correttamente";
				break;
			case 101:
				echo "<p class=success>[$msg] Acquisto effettuato correttamente";
				break;	
			default:
				echo "<p class=error>[$msg] Errore inatteso";
				break;	
		}
		
		echo "</p>";
	}
	
	//Trovare il nome degli aeroporti dal codice del volo
	function getAeroportiByCodVolo($codVolo) {
		$conn = creaConnessione();
		$aeroporti=array();
		
		//Dato il codice del volo, trovo aeroporto di partenza e di arrivo
		$q="SELECT Tipo_Aeroporto, Citta, Stato
			FROM Voli AS v
			JOIN Tipo AS t ON v.CodVolo = t.FK_Volo
			JOIN Aeroporti AS a ON a.CodAeroporto = t.FK_Aeroporto
			WHERE CodVolo = $codVolo;";
		$result=$conn->query($q);
		
		//Il num_rows deve essere due dato che la query restituisce la coppia di aeroporti
		if($result->num_rows == 2) {
			while($riga=$result->fetch_assoc()) {
				$citta=$riga["Citta"]." [".$riga["Stato"]."]";
				$aeroporti[$riga["Tipo_Aeroporto"]] = $citta;
			}
		}
		
		$conn->close();
		return $aeroporti;
	}
	
	function getPostiDisponibiliByCodVolo($codVolo) {
		$conn = creaConnessione();
		
		$q = "	SELECT Posti
					FROM Voli
					WHERE CodVolo = $codVolo; ";
		$result=$conn->query($q);
		
		//num_rows deve essere 1 dato che restituisce solo la riga dei posti
		if($result->num_rows == 1) {
			$riga=$result->fetch_assoc();
			$posti=$riga["Posti"];
		}
		
		$q = "	SELECT SUM(Posti_Acquistati) as Posti_Acquistati
				FROM Acquista
				WHERE FK_Volo = $codVolo; ";
		$result=$conn->query($q);
		
		if($result->num_rows == 1) {
			$riga=$result->fetch_assoc();
			$postiAcquistati=$riga["Posti_Acquistati"];
		}
		
		$posti=$posti-$postiAcquistati;
		
		$conn->close();
		return $posti;
	}
	
	//Trovo tutti i dati sui voli
	function getVoli() {
		$conn = creaConnessione();
		$voli=array();
		
		$q= " SELECT * FROM Voli";
		$result = $conn->query($q);
		while($riga = $result->fetch_assoc()) {
			$voli[]=$riga;
		}
		
		$conn->close();
		return $voli;
	}
	
	//Trovo tutti i dati di tutti gli utenti
	function getUtenti() {
		$conn = creaConnessione();
		$utenti=array();
		
		$q= " SELECT * FROM Utenti";
		$result = $conn->query($q);
		while($riga = $result->fetch_assoc()) {
			$utenti[]=$riga;
		}
		
		$conn->close();
		return $utenti;
	}
	
	//Prenotazione del volo dato un utente e dato un volo
	function prenotaVolo($emailUtente, $codVolo, $quantita) {
		$conn = creaConnessione();
		
		$q = "	INSERT INTO Acquista (Mail_Cliente, FK_Volo, Posti_Acquistati) VALUES 
					('$emailUtente', $codVolo, $quantita);";
		$result = $conn->query($q);
		
		if($conn->errno!=0) {
			return $conn->errno;
		}
		
		return 0;
	}
	
	
	//Mostra una tabella con l'utente, il volo e la durata in ore
	function creaTabellaVoli() {
		$conn = creaConnessione();
		
		$q =   "SELECT acq.Mail_Cliente, v.CodVolo, a.Citta, a.Stato, 
					t.Tipo_Aeroporto, v.Durata, acq.Posti_Acquistati
				FROM Voli AS v
				JOIN Tipo AS t ON t.FK_Volo = v.CodVolo
				JOIN Aeroporti AS a ON a.CodAeroporto = t.FK_Aeroporto
				JOIN Acquista AS acq ON acq.FK_Volo = v.CodVolo";
		$result = $conn->query($q);
		
		$listaVoli=array();
		
		while($riga = $result->fetch_assoc()) {
			
			$mailCliente=$riga["Mail_Cliente"];
			$codVolo=$riga["CodVolo"];
			$citta=$riga["Citta"];
			$stato=$riga["Stato"];
			$tipo_Aeroporto=$riga["Tipo_Aeroporto"];
			$durata=$riga["Durata"];
			$posti_Acquistati=$riga["Posti_Acquistati"];
			
			if($tipo_Aeroporto == "Partenza") {
				$listaVoli[$codVolo]["Citta_Partenza"] = $citta;
				$listaVoli[$codVolo]["Stato_Partenza"] = $stato;
			}
			
			echo "<pre>";
			print_r($riga);
			echo "</pre>";
		}
		
		
		die();
	}
?>