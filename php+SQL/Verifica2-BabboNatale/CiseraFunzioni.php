<?php
	//Cisera Federico 5DIT 10/12/2025
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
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
				echo "CODICE 4 = Il nome utente già esiste nel DB";
				break;	
			case 5:
				echo "CODICE 5 = Il nome del bambino esiste già";
				break;	
			case 6:
				echo "CODICE 5 = Il nome del regalo esiste già";
				break;		
		}
		echo "</p>";
	}
	
	function verificaUtente($nomeUtente) {
		$f=apriFile("CiseraUtenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente, password, Livello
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
	
	function verificaLogin($nomeUtente, $password) {
		$f=apriFile("CiseraUtenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//NomeUtente, password, Livello
			if(count($rigaEsplosa)==3) {
				$nomeUtenteFile=trim($rigaEsplosa[0]);
				$passwordFile=trim($rigaEsplosa[1]);
				if(($nomeUtente==$nomeUtenteFile)&& ($password==$passwordFile)) {
					fclose($f);
					return trim($rigaEsplosa[2]);
				}
			}
		}
		fclose($f);
		return -1;
	}
	
	function prendiBambini() {
		$f=apriFile("BAMBINI/CiseraListaBambini.txt", "r");
		$listaBambini=array();
		while($riga=trim(fgets($f))) {
			//NomeBambino
			$nomeBambino=trim($riga);
			$listaBambini[]=$nomeBambino;
		}
		fclose($f);
		return $listaBambini;
	}
	
	function verificaBambino($nome) {
		$f=apriFile("BAMBINI/CiseraListaBambini.txt", "r");
		while($riga=trim(fgets($f))) {
			//NomeBambino
			$nomeBambino=trim($riga);
			if($nomeBambino==$nome) {
				fclose($f);
				return true;
			}
		}
		fclose($f);
		return false;
	}
	
	function aggiungiBambino($nome) {
		$f=apriFile("BAMBINI/CiseraListaBambini.txt", "a");
		$testo="$nome\n";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function prendiListaRegali() {
		$f=apriFile("REGALI/CiseraListaRegali.txt", "r");
		$listaRegali=array();
		while($riga=trim(fgets($f))) {
			//NomeRegalo
			$nome=trim($riga);
			$listaRegali[]=$nome;
		}
		fclose($f);
		return $listaRegali;
	}
	
	function verificaRegalo($nome) {
		$f=apriFile("REGALI/CiseraListaRegali.txt", "r");
		while($riga=trim(fgets($f))) {
			//NomeRegalo
			$nomeRegalo=trim($riga);
			if($nomeRegalo==$nome) {
				fclose($f);
				return true;
			}

		}
		fclose($f);
		return false;
	}
	
	function aggiungiRegalo($nome) {
		$f=apriFile("REGALI/CiseraListaRegali.txt", "a");
		$testo="$nome\n";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function assegnaRegalo($bambino, $regalo) {
		$f=apriFile("CiseraRegali.natale", "a");
		$testo="$bambino#$regalo\n";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function prendiListaRegaliAssegnati() {
		$f=apriFile("CiseraRegali.natale", "r");
		$listaRegaliAssegnati=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Bambino, regalo
			if(count($rigaEsplosa)==2) {
				$bambino=trim($rigaEsplosa[0]);
				$regalo=trim($rigaEsplosa[1]);
				$listaRegaliAssegnati[$bambino]=$regalo;
			}
		}
		fclose($f);
		return $listaRegaliAssegnati;
	}
?>