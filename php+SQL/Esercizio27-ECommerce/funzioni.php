<?php	
	function creaConnessione() {
		$host = "172.16.16.5";
		$user = "federico.cisera";
		$pass = "bzPOmz0GBJ6u";
		$db = "federicocisera_db";
		$conn = new mysqli($host, $user, $pass, $db) or die("Errore nella connessione al DB");
		return $conn;
	}
	
	function controlloErrori($err){
		switch((int)$err){
			case 1:
				$s = "<p class=err>[$err] Accesso non valido";
				break;
			case 2:
				$s = "<p class=err>[$err] Utente inesistente";
				break;
			case 4:
				$s = "<p class=err>[$err] Le password non coincidono";
				break;
			case 6:
				$s = "<p class=err>[$err] Accesso non autorizzato";
				break;
			case 7:
				$s = "<p class=err>[$err] Nuova password uguale alla vecchia";
				break;
			case 10:
				$s = "<p class=success>[$err] Password cambiata correttamente";
				break;
			case 11:
				$s = "<p class=err>[$err] Errore nel cambio password";
				break;	
			case 100:
				$s = "<p class=success>[$err] Logout effettuato";
				break;
			case 1062:
				$s = "<p class=err>[$err] Valore ripetuto";
				break;
			case -1:
				$s = "<p class=err>[$err] Errore di registrazione";
				break;
			default:
				$s = "<p class=err>[$err] Errore generico";
				break;
		}
		$s .= "</p>";
		return $s;
	}

	function verificaLogin($nomeUtente, $passUtente){
		$conn = creaConnessione();
		$query = "SELECT * FROM Utente WHERE NomeUtente LIKE '$nomeUtente' AND PASSWORD LIKE '$passUtente';";
		
		$result = $conn->query($query);
		if($result->num_rows == 1){
			$ret = array();
			$utente = $result->fetch_assoc();
			$ret['Nome'] = $utente['NomeUtente'];
			$ret['CodUtente'] = $utente['CodUtente'];
			$conn->close();
			return $ret;
		}
		$conn->close();
		return null;
	}
	
	function inserisciUtente($nomeUtente, $nome, $password){
		$conn = creaConnessione();
		$query = "INSERT INTO Utente(NomeUtente,Nome,PASSWORD) VALUES ('$nomeUtente','$nome','$password');";

		$conn->query($query);
		echo "<pre>";
		print_r($conn);
		echo "</pre>";
		if($conn->errno == 1062){
			$conn->close();
			return 1062;
		}
		if($conn->affected_rows == 1){
			$conn->close();
			return array("NomeUtente" => $nomeUtente, "Nome" => $nome,"CodUtente" => $conn->insert_id);
		}
		$conn->close();
		return -1;
	}
	
	function cambiaPassword($cod, $vecchia, $passUser){
		$conn = creaConnessione();
		$query = "UPDATE Utente SET PASSWORD = '$passUser' WHERE CodUtente = $cod AND PASSWORD LIKE '$vecchia'";

		$conn->query($query);
		if($conn->affected_rows == 1){
			$conn->close();
			return true;
		}
		$conn->close();
		return false;
		
		
	}

	function getArticoli() {
		$conn= creaConnessione();
		$articoli=array();
		
		$q = "SELECT * FROM Articolo ORDER BY Nome Asc";
		$result = $conn->query($q);
		
		//Fetch_assoc ritorna la prossima riga del risultato come array associato con campi come chiave
		while($articolo = $result->fetch_assoc()) {
			$articoli[] = $articolo;
		}
		
		$conn->close();
		return $articoli;
	}
	
	function getOrdini($codUtente) {
		$conn= creaConnessione();
		$ordini=array();
		
		//Seleziona tutti gli ordini e i dettagli, compresi i dettagli dell'articolo 
		$q = "	SELECT * 
				FROM Ordine AS o
				JOIN Dettagli_Ordine as d ON o.CodOrdine = d.CodOrdine
				JOIN Articolo AS a ON a.CodArticolo = d.CodArticolo
				WHERE o.CodUtente = $codUtente 
				ORDER BY o.Data DESC";
		$result = $conn->query($q);
		
		//Fetch_assoc ritorna la prossima riga del risultato come array associato con campi come chiave
		while($ordine = $result->fetch_assoc()) {
			$ordini[$ordine["CodOrdine"]][] = $ordine;
		}
		
		$conn->close();
		return $ordini;
	}
?>