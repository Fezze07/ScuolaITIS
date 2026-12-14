<?php
    function stampaErrori($err) {
        echo "<p class=err>";
        switch($err) {
            case 1: 
                echo "CODICE 1 = Errore di Login";
                break;
            case 2: 
                echo "CODICE 2 = Errore di Accesso";
                break; 
            case 3: 
                echo "CODICE 3 = Le password non corrispondono";
                break;
            case 4: 
                echo "CODICE 4 = L'utente esiste già nel db";
                break;
			case 5: 
                echo "CODICE 5 = La password è uguale a quella precedente";
                break;
			case 6: 
                echo "CODICE 6 = La password non è stata cambiata correttamente";
                break;
            default: 
                echo "Errore inatteso";
                break;     
        }
        echo "</p>";
    }

	function creaConnessione() {
		//Connessione al DB
        $host="172.16.16.5";
		$userDB="federico.cisera";
		$passwordDB="bzPOmz0GBJ6u";
		$db="federicocisera_db";
		$conn = new mysqli($host, $userDB, $passwordDB, $db) or die("Errore nella connessione");
		return $conn;
	}
	
    //Ritorna vero se l'utente esiste nel DB
    function verificaLogin($nomeUtenteDaCercare, $passwordUtenteDaCercare) {
		$conn=creaConnessione();
		//Eseguo la query per cercare il nome utente e la password
		$q="SELECT * FROM Utenti
			WHERE nomeUtente = '$nomeUtenteDaCercare' 
			AND password = '$passwordUtenteDaCercare'; ";	
		$res = $conn->query($q);

		//Se ritorna una riga, il login ha avuto successo
		if($res->num_rows == 1)	{
			
			//Restituisce un array associativo di cui le chivavi sono i nomi delle colonne nel db;
			$utente = $res->fetch_assoc();
			
			//I dati dell'utente da salvare in sessione
			$user=array();
			$user['nomeUtente'] = $utente['nomeUtente']; 
			$user['codUtente'] = $utente['codUtente'];

			$conn->close();
			return $user;
		}

		//Se non ha avuto successo, ritorno null
		$conn->close();
		return null;
    }
	
	//Aggiungi l'utente al DB (non serve verificare il nome utente, dato che lo fa già il DBMS)
	function aggiungiUtente($nomeUtente, $password) {
		$conn=creaConnessione();
		
		//Eseguo la query per aggiungere l'utente
		$q="INSERT INTO Utenti (nomeUtente, password) VALUES
			('$nomeUtente', '$password'); ";
		$res= $conn->query($q);
		
		//Provo gli errori
		/*
			echo "<pre>";
			print_r($conn);
			echo "</pre>";
			die();
		*/
		
		//Se ricevo errore (errno) uguale a 1062 vuol dire che il nome utente esiste già
		if($conn->errno==1062) {
			$conn->close();
			return 1062;
		}
		
		//Affected_rows indica quante righe sono state modificate con l'ultima query
		if($conn->affected_rows==1) {
			
			//Vuol dire che ha avuto successo
			$conn->close();
			return 0;
			
			//In caso volessi rimandare direttamente alla homepage con i dati
			//return array("nomeUtente" => $nomeUtente, "codUtente" => $conn->insert_id);
		}

		$conn->close();
		return -1;
	}
	
	//Ritorna vero se la password è stata cambiata con successo
	function cambiaPassword($codUtente, $vecchiaPassword, $nuovaPassword) {
		$conn=creaConnessione();
		
		//Eseguo la query per modificare la password
		$q="UPDATE Utenti
			SET password= '$nuovaPassword'
			WHERE codUtente= '$codUtente' AND password LIKE '$vecchiaPassword' ; ";
		$res=$conn->query($q);

		//Se ho modificato una sola riga, ho avuto successo
		if($conn->affected_rows==1) {
			$conn->close();
			return true;
		}
		
		//Altrimenti, do errore
		$conn->close();
		return false;
	}
?>