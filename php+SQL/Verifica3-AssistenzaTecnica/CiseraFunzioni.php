<?php
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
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
		}
		echo "</p>";
	}
	
	function verificaUtente($nomeUtente) {
		$f=apriFile("DB/CiseraUtenti.php", "r");
		fgets($f);
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente, Password, Livello
			if(count($rigaEsplosa)==3) {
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
	
	function aggiungiUtente($nomeUtente, $password, $livello) {
		$f=apriFile("DB/CiseraUtenti.php", "a");
		$testo="\n$nomeUtente#$password#$livello";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function verificaLogin($nomeUtente, $password) {
		$f=apriFile("DB/CiseraUtenti.php", "r");
		fgets($f);
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente, Password, Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				$passwordFile=trim($rigaEsplosa[1]);
				if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
					$livello=trim($rigaEsplosa[2]);
					fclose($f);
					return $livello;
				}
			}
		}
		fclose($f);
		return -1;
	}
	
	function prendiListaRichieste() {
		$f=apriFile("DB/CiseraAssistenza.txt", "r");
		$listaRichieste=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Id, Descrizione
			if(count($rigaEsplosa)==2) {
				$id=trim($rigaEsplosa[0]);
				$descrizione=trim($rigaEsplosa[1]);
				$listaRichieste[]=array(
										"Id" => $id,
										"Descrizione" => $descrizione 
										);
			}
		}
		fclose($f);
		return $listaRichieste;
	}
	
	function prendiListaRichiesteCompletate($listaRichieste) {
		$listaUtenti=prendiListaUtenti();
		$nuovaListaRichieste=array();
		
		//Per ogni utente prendo quelle che non sono state completate
		foreach($listaUtenti as $indice => $nomeUtente) {
			$f=apriFile("DB/RICHIESTE/$nomeUtente.assistenza", "a");
			fclose($f);
			$f=apriFile("DB/RICHIESTE/$nomeUtente.assistenza", "r");
			$listaRichiesteIncomplete=array();
			while($riga=trim(fgets($f))) {
				$rigaEsplosa=explode("#", $riga);
				//ID, Descrizine
				if(count($rigaEsplosa)==2) {
					$id=trim($rigaEsplosa[0]);
					$descrizione=trim($rigaEsplosa[1]);
					$listaRichiesteIncomplete[$nomeUtente]=array(
																"Id" => $id,
																"Descrizione" => $descrizione 
																);
				}
			}
			fclose($f);
		}
		
		//Verifico quali ci sono
		foreach($listaRichieste as $indice => $richiesta) {
			$idIndice=$richiesta["Id"];
			foreach($listaRichiesteIncomplete as $nomeUtente => $richiestaIncompleta) {
				$idIncompleta=$richiestaIncompleta["Id"];
				//Se è uguale, vuol dire che deve essere ancora completato
				if($id==$idIncompleta) {
					//Stato (0->Da fare, 1->Completato)
					$nuovaListaRichieste[]=array(
											"Id" => $id,
											"Descrizione" => $descrizione,
											"Stato" => 0 
											);
				}
			}
		}
		return $nuovaListaRichieste;
	}
	
	function prendiListaUtenti() {
		$f=apriFile("DB/CiseraUtenti.php", "r");
		fgets($f);
		$listaUtenti=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente, Password, Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtente=trim($rigaEsplosa[0]);
				$listaUtenti[]=$nomeUtente;
			}
		}
		fclose($f);
		return $listaUtenti;
	}
	
	function calcolaUltimoID() {
		$id=0;
		$f=apriFile("DB/CiseraAssistenza.txt", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Id, Descrizione
			if(count($rigaEsplosa)==2) {
				$id=trim($rigaEsplosa[0]);
			}
		}
		fclose($f);
		return $id+1;
	}
	
	function aggiungiRichiesta($nomeUtente, $descrizione) {
		$id=calcolaUltimoID();
		
		//Aggiungi nel file degli utenti
		$f=apriFile("DB/RICHIESTE/$nomeUtente.assistenza", "a");
		$testo="$id#$descrizione\n";
		fwrite($f, $testo);
		fclose($f);
		
		//Aggiungi nel file indice
		$f=apriFile("DB/CiseraAssistenza.txt", "a");
		$testo="\n$id#$descrizione";
		fwrite($f, $testo);
		fclose($f);
	}
?>