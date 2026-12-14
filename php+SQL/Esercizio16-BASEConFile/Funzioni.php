<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Funzioni
-->

<?php 
	function stampaErrore($err) {
		echo "<p class=errore>";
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
				echo "CODICE 4 = Il nome utente è gia presente nel database";
				break;	
			default:
				echo "Errore Generico";
				break;				
		}
		echo "</p>";
	}
	
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
	function controlloLogin($nomeUtente, $password, $nomeFile) {
		//NomeUtente/Password/Livello
		$f=apriFile($nomeFile, "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				$passwordFile=trim($rigaEsplosa[1]);
				//Controllo se è giusta
				if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
					$livello=trim($rigaEsplosa[2])+0;
					return $livello;
				}
			}
		}
		fclose($f);
		//Se non esiste ritorno -1;
		return -1;
	}
	
	function verificaUtente($nomeUtente) {
		//NomeUtente/Password/Livello
		$f=apriFile("Clienti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				//Verifica se il nome utente esiste (0 => NON esiste, -1 => esiste)
				if(($nomeUtente==$nomeUtenteFile)) {
					return -1;	//Errore
				}
			}
		}
		fclose($f);
		$f=apriFile("Amministratori.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				//Verifica se il nome utente esiste (0 => NON esiste, -1 => esiste)
				if(($nomeUtente==$nomeUtenteFile)) {
					return -1; 	//Errore
				}
			}
		}
		fclose($f);
		//Se non esiste ritorno 0 - Corretto;
		return 0;
	}
	
	function aggiungiUtente($f, $nomeUtente, $password, $livello) {
		//NomeUtente/Password/Livello
		$testo="\n$nomeUtente#$password#$livello";
		fwrite($f, $testo);
		fclose($f);
	}
?>