<?php 
	function stampaErrore($err) {
		echo "<p class=err>";
		switch($err) {
			case 1: 
				echo "CODICE 1 = Errore di Login";
				break;
			case 2: 
				echo "CODICE 2 = Errore di Accesso";
				break;
			case 3: 
				echo "CODICE 3 = Le Password non corrispondono";
				break;	
			case 4: 
				echo "CODICE 4 = Il nome utente già esiste nel DB";
				break;	
			case 5: 
				echo "CODICE 5 = Non hai selezionato nessuna opzione";
				break;
			case 6: 
				echo "CODICE 6 = Non hai selezionato la quantità";
				break;			
			default:
				echo "Errore Generico";
				break;				
		}
		echo "</p>";
	}
	
	function distruggiSessione($paginaReindirizzamento, $err) {
		session_start();
		session_destroy();
		if($err!=null){
			header("location: $paginaReindirizzamento?err=$err");
			die();
		}
		header("location: $paginaReindirizzamento");
		die();
	}
	
	function apriFile($nomeFile, $modalita) {
		$f= fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
	//NomeUtente#Password
	function verificaUtente($nomeUtente) {
		$f=apriFile("Utenti.php", "r");
		while($riga= trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Nome, Password
			if(count($rigaEsplosa)==2) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				if($nomeUtente==$nomeUtenteFile) {
					fclose($f);
					return true;
				}
			}
		}
		fclose($f);
		return false;
	}
	
	function aggiungiUtente($nomeUtente, $password) {
		$f=apriFile("Utenti.php", "a");
		//Nome, Password
		$testo="$nomeUtente#$password\n";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function verificaLogin($nomeUtente, $password) {
		$f=apriFile("Utenti.php", "r");
		while($riga= trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Nome, Password
			if(count($rigaEsplosa)==2) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				$passwordFile=trim($rigaEsplosa[1]);
				if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
					fclose($f);
					return false;
				}
			}
		}
		fclose($f);
		return true;
	}
	
	function prendiLista() {
		$f=apriFile("Articoli.negozio", "r");
		$lista=array();
		while($riga= trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Nome, Prezzo
			if(count($rigaEsplosa)==2) {
				$nome=trim($rigaEsplosa[0]);
				$prezzo=trim($rigaEsplosa[1]);
				$lista[$nome]=$prezzo;
			}
		}
		fclose($f);
		return $lista;
	}

	function cercaPrezzo($nomeDaCercare) {
		$f=apriFile("Articoli.negozio", "r");
		while($riga= trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Nome, Prezzo
			if(count($rigaEsplosa)==2) {
				$nome=trim($rigaEsplosa[0]);
				$prezzo=trim($rigaEsplosa[1]);
				if($nomeDaCercare==$nome) {
					fclose($f);
					return $prezzo;
				}
			}
		}
		fclose($f);
		return -1;
	}

	function stampaScontrino($totale) {
		$nomeUtente=$_SESSION["nomeUtente"];
		$f=apriFile("SCONTRINI/$nomeUtente.scontrino", "a");
		$data=date("Y-m-d-H:i"); 
		$testo="$data#$totale\n";
		fwrite($f, $testo);
		fclose($f);
	}
?>