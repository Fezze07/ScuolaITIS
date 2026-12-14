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
                echo "CODICE 4 = Il nome utente già esiste nel DB";
                break;           
            default:
                echo "Errore generico";
                break;
        }
        echo "</p>";
    }
    
    function creaConnessione() {
        $host="192.168.1.100";
        $userDB="federico";
        $password="Fezze2007!";
        $db="Scuola";
        $conn=new mysqli($host, $userDB, $password, $db) or die("Errore nella connessione al database");
        return $conn;
    }

    function acreaConnessione() {
        $host="172.16.16.5";
		$userDB="federico.cisera";
		$passwordDB="bzPOmz0GBJ6u";
		$db="federicocisera_db";
		$conn = new mysqli($host, $userDB, $passwordDB, $db) or die("Errore nella connessione");
		return $conn;
	}

    function verificaLogin($nomeUtente, $password) {
        $conn=creaConnessione();

        $q= "SELECT Tipo FROM Utenti WHERE NomeUtente = '$nomeUtente' AND Password = '$password'; ";
        $res= $conn->query($q);

        //Verifico se l'utente esiste (num_rows==1)
        if($res->num_rows == 1) {
            $utente=$res->fetch_assoc();
            $conn->close();
            return $utente;
        }

        //Non esiste l'utente
        $conn->close();
        return null;
    }

    function reindirizzaUtente($nomeUtente) {
        $conn=creaConnessione();
        
        //Cerco il tipo dell'utente
        $q= "SELECT Tipo FROM Utenti WHERE NomeUtente = '$nomeUtente'; ";
        $res= $conn->query($q);

        //Verifico se l'utente esiste (num_rows==1)
        if($res->num_rows == 1) {
            $utente=$res->fetch_assoc();

            $tipo=$utente["Tipo"];
            if($tipo=="Cliente") {
                header("location: HomepageClienti.php");
                $conn->close();
                die();
            } else {
                header("location: HomepageAdmin.php");
                $conn->close();
                die();
            }
        }
    }

    function aggiungiUtente($nomeUtente,$password) {
        $conn=creaConnessione();

        //Aggiungo l'utente alla tabella Utenti
        $q="INSERT INTO Utenti (NomeUtente, Password) VALUES 
            ('$nomeUtente', '$password'); ";
        $res=$conn->query($q);

        //Verifico che il nome utente non esista già
        if($conn->errno == 1062) {
            $conn->close();
            return 4;
        }

        //Controllo se ha avuto successo
        if($conn->affected_rows == 1) {
            $conn->close();
            return 0;
        }

        //Problema generico
        $conn->close();
        return -1;
    }
?>