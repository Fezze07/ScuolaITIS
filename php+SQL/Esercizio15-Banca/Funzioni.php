<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
-->

<?php
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
	// 0 -> Livello Clienti
	// 1 -> Livello Amministratori
	function controllaUtenti($f, $nomeUtente, $password) {
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente/Password/Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=$rigaEsplosa[0];
				$passwordFile=$rigaEsplosa[1];
				//Controllo
				if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
					$livello=$rigaEsplosa[2];
					switch($livello) {
						case 0:
							//Clienti
							$saldo=prendiSaldiCliente($nomeUtente);
							header("location: HomepageClienti.php?nomeUtente=$nomeUtente&saldo=$saldo");
							die();
							break;
						case 1:
							//Admin
							header("location: HomepageAdmin.php?nomeUtente=$nomeUtente");
							die();
							break;	
					}
				}
			}
		}
		return;
	}

	function cercaUtente($f, $nomeUtente) {
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente/Password/Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				if($nomeUtenteFile==$nomeUtente) {
					return true;
				}
			}
		}
		return false;
	}

	function scriviTransazione($f, $saldo, $valore, $transazione) {
		$data=prendiData();
		switch($transazione) {
			case "1":
				//Scrivi nel File 1=deposito
				//I dati devono essere nel file di ogni utente: data#importo#tipo
				$testo="$data#$valore#1\n";
				$saldo+=$valore;
				break;
        	case "2":
				//2=prestito
				$testo="$data#$valore#2\n";
				$saldo-=$valore;
				break;
		}
		fwrite($f, $testo);
		fclose($f);
		return $saldo;
	}

	function stampaTransazioni($f) {
		$storico=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//data#importo#tipo 
			if(count($rigaEsplosa)==3) {
				$data=trim($rigaEsplosa[0]);
				$importo=trim($rigaEsplosa[1]);
				$tipo=trim($rigaEsplosa[2]);
				switch($tipo) {
					case "1":
						//1=deposito
						$testo="Deposito di $importo €, il giorno : $data";
						$storico[]=$testo;
						break;
					case "2":
						//2=prestito
						$testo="Prestito di $importo €, il giorno : $data";
						$storico[]=$testo;
						break;
				}
			}
		}
		return $storico;
	}

	function prendiData() {
    	$data = date("Y-m-d-H:i"); 
    	return $data;
	}

	function stampaLista($ordine) {
		//Prendo tutti gli utenti
		$listaUtenti=prendiUtenti();
		$listaSaldi=array();
		foreach($listaUtenti as $indice => $nomeUtente) {
			//Apre il File di ogni utente
			//Prendo tutte le transazioni e ricava il saldo
			$listaSaldi[$nomeUtente]=prendiSaldiClienti($nomeUtente);
		}
		//Ordina secondo l'ordine
		switch($ordine) {
			case 1:
				//Crescente
				asort($listaSaldi);
				break;
			case 2:
				//Decrescente
				arsort($listaSaldi);
				break;	
		}
		return $listaSaldi;
	}

	function prendiUtenti() {
		$f=apriFile("Clienti.php", "r");
		$listaUtenti=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente/Password/Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtente=trim($rigaEsplosa[0]);
				$listaUtenti[]=$nomeUtente;
			}
		}
		return $listaUtenti;
	}

	function prendiSaldiClienti($nomeUtente) {
		//Crea il File se non esiste
		$f=apriFile("Transazioni$nomeUtente.txt", "a");
		$f=apriFile("Transazioni$nomeUtente.txt", "r");
		$saldo=0;
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//data#importo#tipo
			if(count($rigaEsplosa)==3) {
				$importo=trim($rigaEsplosa[1])+0;
				$tipo=trim($rigaEsplosa[2])+0;
				switch($tipo) {
					case 1: 
						//Deposito
						$saldo+=$importo;
						break;
					case 2: 
						//Prestito
						$saldo-=$importo;
						break;	
				}
			}
		}
		return $saldo;
	}
	
	function prendiSaldiCliente($nomeUtente) {
		//Crea il File se non esiste
		$f=apriFile("Transazioni$nomeUtente.txt", "a");
		$f=apriFile("Transazioni$nomeUtente.txt", "r");
		$saldo=0;
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//data#importo#tipo
			if(count($rigaEsplosa)==3) {
				$importo=trim($rigaEsplosa[1])+0;
				$tipo=trim($rigaEsplosa[2])+0;
				switch($tipo) {
					case 1: 
						//Deposito
						$saldo+=$importo;
						break;
					case 2: 
						//Prestito
						$saldo-=$importo;
						break;	
				}
			}
		}
		return $saldo;
	}
?>	