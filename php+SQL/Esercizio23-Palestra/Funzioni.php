<?php
	function stampaErrore($err) {
		echo "<p class=err>";
		switch($err) {
			case 1:
				echo "Errore di Login";
				break;
			case 2:
				echo "Errore di Accesso";
				break;
			case 3:
				echo "Le password non corrispondono";
				break;
			case 4:
				echo "L'email è gia associata ad un account";
				break;
			case 5:
				echo "Hai raggiunto il massimo numero di accessi";
				break;	
			default:
				echo "Errore generico";
				break;	
		}
		echo "</p>";
	}
	
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
	function verificaLogin($email, $password) {
		$f=apriFile("DB/Utenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Livello, Email, password, nome, cognome
			if(count($rigaEsplosa)==5) {
				$emailFile=trim($rigaEsplosa[1]);
				$passwordFile=trim($rigaEsplosa[2]);
				if(($email==$emailFile) && ($password==$passwordFile)) {
					$livello=trim($rigaEsplosa[0]);
					fclose($f);
					return $livello;
				}
			}
		}
		fclose($f);
		return -1;
	}
	
	function trovaLivelloUtente($email) {
		$f=apriFile("DB/Utenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", trim($riga));
			//Livello, Email, password, nome, cognome
			if(count($rigaEsplosa)==5) {
				$emailFile=trim($rigaEsplosa[1]);
				if(($email==$emailFile)) {
					$livello=trim($rigaEsplosa[0]);
					fclose($f);
					return $livello;
				}
			}
		}
		fclose($f);
		return -1;
	}
	
	function redirectUtente($livello) {
		switch($livello) {
			case 0:
				header("location: HomepagePersonalTrainer.php");
				break;
				die();
			case 1:
				header("location: HomepageClienti.php");
				break;
				die();	
			default:
				header("location: Login.php?err=1");
				break;
				die();		
		}
	}
	
	function verificaEmail($email) {
		$f=apriFile("DB/Utenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Livello, Email, password, nome, cognome
			if(count($rigaEsplosa)==5) {
				$emailFile=trim($rigaEsplosa[1]);
				if(($email==$emailFile)) {
					fclose($f);
					return true;
				}
			}
		}
		fclose($f);
		return false;
	}
	
	function aggiungiUtente($livello, $email, $password, $nome, $cognome) {
		$f=apriFile("DB/Utenti.php", "a");
		//Livello, Email, password, nome, cognome
		$testo="\n$livello#$email#$password#$nome#$cognome";
		fwrite($f, $testo);
		fclose($f);
	}
	
	function trovalistaPersonalTrainer() {
		$f=apriFile("DB/Utenti.php", "r");
		$listaPersonalTrainer=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Livello, Email, password, nome, cognome
			if(count($rigaEsplosa)==5) {
				$livello=trim($rigaEsplosa[0]);
				if($livello==0) {
					$email=trim($rigaEsplosa[1]);
					$nome=trim($rigaEsplosa[3]);
					$cognome=trim($rigaEsplosa[4]);
					$listaPersonalTrainer[$email]=array($nome, $cognome);
				}
			}
		}
		fclose($f);
		return $listaPersonalTrainer;
	}
	
	function trovaNomeCognomeDaMail($email) {
		$f=apriFile("DB/Utenti.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Livello, Email, password, nome, cognome
			if(count($rigaEsplosa)==5) {
				$emailFile=trim($rigaEsplosa[1]);
				if($email==$emailFile) {
					$nome=trim($rigaEsplosa[3]);
					$cognome=trim($rigaEsplosa[4]);
					$dati=array($nome, $cognome);
				}
			}
		}
		fclose($f);
		return $dati;
	}

	function trovaListaClienti($emailPersonalTrainer) {
		$f=apriFile("DB/Associazioni.php", "r");
		$listaClienti=array();
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//EmailUtente, EmailPersonalTrainer
			if(count($rigaEsplosa)==2) {
				$emailUtente=trim($rigaEsplosa[0]);
				$emailPersonalTrainerFile=trim($rigaEsplosa[1]);
				if($emailPersonalTrainerFile==$emailPersonalTrainer) {
					$listaClienti[]=$emailUtente;
				}
			}
		}
		fclose($f);
		return $listaClienti;
	}
	
	function trovaDatiCliente($emailUtente) {
		$f=apriFile("DB/Accessi.php", "r");
		$accessi=0;
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//Email, Data
			if(count($rigaEsplosa)==2) {
				$emailUtenteFile=trim($rigaEsplosa[0]);
				if($emailUtente==$emailUtenteFile) {
					$accessi++;
				}
			}
		}
		fclose($f);
		$dati=array(null, -1);
		$f=apriFile("DB/Associazioni.php", "r");
		while($riga=trim(fgets($f))) {
			$rigaEsplosa=explode("#", $riga);
			//EmailUtente, EmailPersonalTrainer
			if(count($rigaEsplosa)==2) {
				$emailUtenteFile=trim($rigaEsplosa[0]);
				$emailPersonalTrainer=trim($rigaEsplosa[1]);
				if($emailUtente==$emailUtenteFile) {
					$dati=array($accessi, $emailPersonalTrainer);
				}
			}
		}
		fclose($f);
		return $dati;
	}

	function aggiungiPersonalTrainer($emailUtente, $emailPersonalTrainer) {
		$f=apriFile("DB/Associazioni.php", "a");
		//EmailUtente, EmailPersonalTrainer 
		$testo="\n$emailUtente#$emailPersonalTrainer";
		fwrite($f, $testo);
		fclose($f);
	}

	function decrementaAccessi($emailUtente) {
		$f=apriFile("DB/Accessi.php", "a");
		$data=date("Y-m-d H:i:s");
		$testo="\n$emailUtente#$data";
		fwrite($f, $testo);
		fclose($f);
	}
?>