<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina FUNZIONI
-->

<?php
	function apriFile($nomeFile, $modalita) {
		$f=fopen("$nomeFile", "$modalita") or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}

	function controllaUtenti($f, $numPagina, $email, $password) {
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//Nome, Cognome, Email, Password, Livello
				$emailFile=trim($rigaEsplosa[2]);
				$passwordFile=trim($rigaEsplosa[3]);
				$livello=trim($rigaEsplosa[4]);
				if(($email==$emailFile) && ($password==$passwordFile)) {
					header("location: Pagina$numPagina.php?email=$email");
					fclose($f);
					die();
				}
			}
		}
	}
	
	function cercaUtente($utente) {
		$f=apriFile("Clienti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//Nome, Cognome, Email, Password, Livello
				$emailFile=trim($rigaEsplosa[2]);
				if($emailFile==$utente) {
					fclose($f);
					return true;
				}
			}
		}
		fclose($f);
		$f=apriFile("Amministratori.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//Nome, Cognome, Email, Password, Livello
				$emailFile=trim($rigaEsplosa[2]);
				if($emailFile==$utente) {
					fclose($f);
					return true;
				}
			}
		}
		fclose($f);
		return false;
	}
	
	function prendiCatalogo($f) {
		$catalogo=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=trim($rigaEsplosa[0]);
				$titolo=trim($rigaEsplosa[1]);
				$autore=trim($rigaEsplosa[2]);
				$anno=trim($rigaEsplosa[3]);
				$disponibilita=trim($rigaEsplosa[4]);
				if($disponibilita+0 ==0) {
					//Disponibile
					$disponibilita="Disponibile";
				} elseif($disponibilita+0 ==1) {
					$disponibilita="NON Disponibile";
				} else {
					die("Errore nel file Biblioteca.lib");
				}
				$testo="$disponibilita - $titolo di $autore, scritto nel $anno con ISBN = $ISBN\n";
				$catalogo[] = $testo;
			}
		}
		return $catalogo;
	}
	
	function prendiLibriPrestito($f) {
		$prestito=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==2) {
				//ISBN,Data
				$ISBN=trim($rigaEsplosa[0]);
				$titolo=cercaPerISBN($ISBN);
				$data=trim($rigaEsplosa[1])+0;
				$data=date("d/m/Y H:i", $data);
				$testo="$data - $titolo\n";
				$prestito[] = $testo;
			}
		}
		return $prestito;
	}

	function prendiTitoliLibriPrestito($f) {
		$prestito=array();
		$contaISBN=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==2) {
				//ISBN,Data
				$ISBN=trim($rigaEsplosa[0]);
				if(!isset($contaISBN[$ISBN])) {
					$contaISBN[$ISBN]=1;
				} else {
					$contaISBN[$ISBN]++;
				}
			}
		}
		//Controlla se gli ISBN sono inseriti in un numero pari (libro restituito) o dispari (libro in prestito)
		foreach($contaISBN as $ISBN => $conta) {
			if(($conta%2)!=0) {
				$titolo=cercaPerISBN($ISBN);
				$prestito[] = "$titolo\n";
			}
		}
		return $prestito;
	}

	function controllaISBN($ISBNdaCercare) {
		$f=apriFile("Biblioteca.bib", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=trim($rigaEsplosa[0]);
				if($ISBNdaCercare==$ISBN) {
					//Esiste
					return true;
				}
			}
		}
		//Non Esiste
		return false;
		fclose($f);
	}

	function controllaProprietario($ISBNdaCercare) {
		//Controllo se il libro è in prestito o in biblioteca
		$f=apriFile("Biblioteca.bib", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=trim($rigaEsplosa[0]);
				//Disponibilita = 0 = Disponibile
				$disponibilita=trim($rigaEsplosa[4]);
				if(($ISBNdaCercare==$ISBN) && ($disponibilita==0)) {
					//In biblioteca
					return "Biblioteca";
				}
			}
		}
		fclose($f);
		//Controllo per ogni Utente
		$f=apriFile("Clienti.php", "r");
		$listaUtenti=array();
		fgets($f);
		while($riga=trim(fgets($f))) {
			//Nome, Cognome, Email, Password, Livello
			$rigaEsplosa=explode("#", $riga);
			$email=trim($rigaEsplosa[2]);
			$listaUtenti[]=$email;
		}
		fclose($f);
		//Controlla per ogni File Utente
		foreach($listaUtenti as $indice => $email) {
			$f=apriFile("$email.lib", "r");
			$prestito=prendiTitoliLibriPrestito($f);
			//Prendo l'ISBN associato al titolo presenti nel file
			foreach($prestito as $indice => $testo) {
				$ISBN=cercaPerTitolo($testo);
				if($ISBNdaCercare==$ISBN) {
					//Se lo trovo, ritorno il proprietario
					return $email;
				}
			}
			fclose($f);
		}

	}

	function forzaRestituzione($ISBNdaRestituire, $proprietario) {
		//Scrivo nel file Utenti
		$f=apriFile("$proprietario.lib", "a");
		$data=time();
        $testo="$ISBNdaRestituire#$data\n";
		fwrite($f, $testo);
		fclose($f);
		//Riscrivo il file Biblioteca.bib per forzare la restituzione
		$f=apriFile("Biblioteca.bib", "r");
		$catalogo=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=$rigaEsplosa[0];
				$titolo=$rigaEsplosa[1];
				$autore=$rigaEsplosa[2];
				$anno=$rigaEsplosa[3];
				$disponibilita=$rigaEsplosa[4];
				//Trova le righe da cambiare
				if($ISBNdaRestituire==$ISBN) {
					//Disponibilita = 0 = Disponibile
					$disponibilita=0;
				}
				$testo="$ISBN#$titolo#$autore#$anno#$disponibilita\n";
				$catalogo[]=$testo;
			}
		}
		fclose($f);

		//Riscrivi il File
		$f=apriFile("Biblioteca.bib", "w");
		foreach($catalogo as $indice => $testo) {
			fwrite($f, $testo);
		}
		fclose($f);
	}

	function cercaPerISBN($ISBNdaCercare) {
		$f=apriFile("Biblioteca.bib", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=trim($rigaEsplosa[0]);
				$titolo=trim($rigaEsplosa[1]);
				if($ISBNdaCercare==$ISBN) {
					return $titolo;
				}
			}
		}
		fclose($f);
	}

	function cercaPerTitolo($titolodaCercare) {
		$f=apriFile("Biblioteca.bib", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			if(count($rigaEsplosa)==5) {
				//ISBN,Titolo,Autore,Anno,Disponibile
				$ISBN=trim($rigaEsplosa[0]);
				$titolo=trim($rigaEsplosa[1]);
				if(trim($titolodaCercare)==$titolo) {
					return $ISBN;
				}
			}
		}
		fclose($f);
	}
?>