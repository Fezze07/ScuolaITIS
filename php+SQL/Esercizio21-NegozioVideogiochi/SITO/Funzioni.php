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
                echo "CODICE 5 = Il codice del prodotto esiste già nel db";
                break;
            case 6: 
                echo "CODICE 6 = L'inventario è vuoto!";
                break; 
            case 7: 
                echo "CODICE 7 = Non hai selezionato nessuna opzione";
                break;
            case 8: 
                echo "CODICE 8 = La quantità selezionata non è disponibile";
                break;
            case 9: 
                echo "CODICE 9 = Il tipo di prodotto selezionato non è valido";
                break;
            case 10: 
                echo "CODICE 10 = Non è stato trovato nulla corrispondente alla tua ricerca";
                break;
            case 11: 
                echo "CODICE 11 = Hai inserito dei parametri vuoti";
                break;
            case 12: 
                echo "CODICE 12 = Tag non valido";
                break;                
            default: 
                echo "Errore inatteso";
                break;     
        }
        echo "</p>";
    }

    function apriFile($nomeFile, $modalita) {
        $f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
        return $f;
    }
	
	//Nome, Carattere da Cambiare, Carattere che sostituisce
	function sostituisciCarattere($nome, $char1, $char2) {
		for($i=0; $i<strlen($nome); $i++) {
			if($nome[$i]==$char1) {
				$nome[$i]=$char2;
			}
		}
		return $nome;
	}

    //Ritorna vero se l'utente esiste nel DB
    function verificaUtente($nomeUtenteDaCercare) {
        $f=apriFile("DB/Utenti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome Utente, Password, Livello
            if(count($rigaEsplosa)==3) {
                $nomeUtente=trim($rigaEsplosa[0]);
                if($nomeUtente==$nomeUtenteDaCercare) {
                    fclose($f);
                    return true;
                }
            }
        }
        fclose($f);
        return false;
    }

    function aggiungiUtente($nomeUtente, $password) {
        $f=apriFile("DB/Utenti.php", "a");
        $testo="\n$nomeUtente#$password#1";
        fwrite($f, $testo);
        fclose($f);
    }

    function aggiungiAdmin($nomeUtente, $password) {
        $f=apriFile("../DB/Utenti.php", "a");
        $testo="\n$nomeUtente#$password#0";
        fwrite($f, $testo);
        fclose($f);
    }

    //Ritorna vero se l'utente esiste nel DB
    function verificaAdmin($nomeUtenteDaCercare) {
        $f=apriFile("../DB/Utenti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome Utente, Password, Livello
            if(count($rigaEsplosa)==3) {
                $nomeUtente=trim($rigaEsplosa[0]);
                if($nomeUtente==$nomeUtenteDaCercare) {
                    fclose($f);
                    return true;
                }
            }
        }
        fclose($f);
        return false;
    }

    //Ritorna il livello se l'utente si autentica correttamente
    function verificaLogin($nomeUtente, $password) {
        $f=apriFile("DB/Utenti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome Utente, Password, Livello
            if(count($rigaEsplosa)==3) {
                $nomeUtenteFile=trim($rigaEsplosa[0]);
                $passwordFile=trim($rigaEsplosa[1]);
                $livello=trim($rigaEsplosa[2]);
                if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
                    fclose($f);
                    return $livello;
                }
            }
        }
        fclose($f);
        return -1; 
    }

    function prendiListaClienti() {
        $f=apriFile("../DB/Utenti.php", "r");
        $listaClienti=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome Utente, Password, Livello
            if(count($rigaEsplosa)==3) {
                $nome=trim($rigaEsplosa[0]);
                $listaClienti[]=$nome;
            }
        }
        fclose($f);
        return $listaClienti; 
    }

    function prendiInventario() {
        $f=apriFile("../DB/Prodotti.php", "r");
		$listaCodici=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
			//Codice, quantita
			if(count($rigaEsplosa)==2){
				$codice=trim($rigaEsplosa[0]);
				$quantita=trim($rigaEsplosa[1]);
				$listaCodici[$codice]=$quantita;
			}
        }
        fclose($f);
		$inventario=array();
		foreach($listaCodici as $codice => $quantita) {
			$f=apriFile("../DB/PRODOTTI/$codice.php", "r");
			while($riga=trim(fgets($f))) {
				$rigaEsplosa=explode("#", $riga);
				//Tipo (1,2,3) + Nome + Prezzo + Parametro1 + Parametro2
				if(count($rigaEsplosa)==5) {
					$tipo=trim($rigaEsplosa[0]);
					$nome=trim($rigaEsplosa[1]);
					$prezzo=trim($rigaEsplosa[2]);
					$parametro1=trim($rigaEsplosa[3]);
					$parametro2=trim($rigaEsplosa[4]);
					$inventario[$codice]=array($tipo, $nome, $prezzo, $quantita, $parametro1, $parametro2);
				}
			}
		}
        return $inventario; 
    }

    function stampaValoreTotaleInventario() {
        $f=apriFile("DB/Prodotti.php", "r");
		$listaCodici=array();
        $totale=0;
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2){
				$codice=trim($rigaEsplosa[0]);
				$quantita=trim($rigaEsplosa[1]);
				$listaCodici[$codice]=$quantita;
			}
        }
        fclose($f);
		foreach($listaCodici as $codice => $quantita) {
			$f=apriFile("DB/PRODOTTI/$codice.php", "r");
			while($riga=trim(fgets($f))) {
				$rigaEsplosa=explode("#", $riga);
				//Tipo (1,2,3) + Nome + Prezzo + Parametro1 + Parametro2
				if(count($rigaEsplosa)==5) {
					$prezzo=trim($rigaEsplosa[2]);
					$t=$prezzo*$quantita;
					$totale+=$t;
				}
			}
			fclose($f);
		}
        return $totale; 
    }

    //Ritorna vero se il codice esiste nel DB
    function verificaCodiceProdotto($codice) {
        $f=apriFile("../DB/Prodotti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2) {
                $codiceFile=trim($rigaEsplosa[0]);
                if(($codiceFile==$codice)) {
                    fclose($f);
                    return true;
                }
            }
        }
        fclose($f);
        return false; 
    }

    function aggiungiProdotto($tipo, $nome, $codice, $prezzo, $quantita, $parametro1, $parametro2) {
        $f=apriFile("../DB/Prodotti.php", "a");
		//Codice, quantita
		$testo="$codice#$quantita\n";
        fwrite($f, $testo);
		fclose($f);
		$f=apriFile("../DB/PRODOTTI/$codice.php", "a");
		//Tipo (1,2,3) + Nome + Prezzo + Parametro1 + Parametro2
		$testo="$tipo#$nome#$prezzo#$parametro1#$parametro2\n";
        fwrite($f, $testo);
        fclose($f);
    }

    function eliminaProdotto($codiceDaEliminare) {
        $f=apriFile("../DB/Prodotti.php", "r");
        $inventario=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2) {
                $codiceFile=trim($rigaEsplosa[0]);
                if(($codiceFile!=$codiceDaEliminare)) {
                    $inventario[]=$riga;
                }
            }
        }
        fclose($f);
        $f=apriFile("../DB/Prodotti.php", "w");
        foreach($inventario as $riga) {
            fwrite($f, $riga."\n");
        }
        fclose($f);
		$fileProdotto = "../DB/PRODOTTI/$codiceDaEliminare.php";
		if(file_exists($fileProdotto)) {
			unlink($fileProdotto);
		}
    }

    function verificaDisponibilita($codice, $quantita) {
        $f=apriFile("../DB/Prodotti.php", "r");
        $inventario=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2) {
                $codiceFile=trim($rigaEsplosa[0]);
                $quantitaFile=trim($rigaEsplosa[1]);
                if(($codiceFile==$codice)) {
                    if(($quantitaFile-$quantita)>=0) {
                        fclose($f);
                        return false;
                    } else {
                        fclose($f);
                        return true;
                    }
                }
            }
        }
    }

    function registraVendita($codice, $quantita) {
        $f=apriFile("../DB/Prodotti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2) {
                $codiceFile=trim($rigaEsplosa[0]);
                $quantitaFile=trim($rigaEsplosa[1]);
                if(($codiceFile==$codice)) {
                    $quantitaFile=$quantitaFile-$quantita;
                }
                //Compongo le nuove righe
				//Codice, quantita
                $testo="$codiceFile#$quantitaFile\n";
                $inventario[]=$testo;
            }
        }
        fclose($f);
        $f=apriFile("../DB/Prodotti.php", "w");
        foreach($inventario as $testo) {
            fwrite($f, $testo);
        }
        fclose($f);
    }

    function getTipoDaCodice($codice) {
        $f=apriFile("../DB/PRODOTTI/$codice.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Tipo (1,2,3) + Nome + Prezzo + Parametro1 + Parametro2
            if(count($rigaEsplosa)==5) {
                $tipo=trim($rigaEsplosa[0]);
            } 
        }
        fclose($f);
        return $tipo;
    }

    function getSconti($tipo, $quantita) {
        $f=apriFile("../DB/Sconti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Tipo (1,2,3) + Quantita Minima + Sconto (%)
            if(count($rigaEsplosa)==3) {
                $tipoFile=trim($rigaEsplosa[0]);
                $quantitaMinima=trim($rigaEsplosa[1]);
                $sconto=trim($rigaEsplosa[2]);
                //Controllo per verifica che la soglia minima sia rispettata
                if(($tipoFile==$tipo) && ($quantita>=$quantitaMinima)) {
                    return $sconto;
                }
            } 
        }
        fclose($f);
        return -1;
    }

    function calcolaPrezzo($codice, $quantita) {
        $f=apriFile("../DB/PRODOTTI/$codice.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Tipo (1,2,3) + Nome + Prezzo + Parametro1 + Parametro2
            if(count($rigaEsplosa)==5) {
                $prezzo=trim($rigaEsplosa[2]);
                $prezzo=$prezzo*$quantita;
            } 
        }
        fclose($f);
        return $prezzo;
    }

    function stampaScontrino($nomeCliente, $nomeProdotto, $quantita) {
        $f=apriFile("../SCONTRINI/$nomeCliente.scontrino", "a");
        $data=date("Y-m-d-H:i");
        $testo="$nomeProdotto#$quantita#$data\n";
        fwrite($f, $testo);
        fclose($f);
    }

    function cercaPerCodice($codice) {
        $f=apriFile("../DB/Prodotti.php", "r");
        $listaCodici=array();
        $risultato=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Codice, quantita
            if(count($rigaEsplosa)==2) {
                $codiceFile=trim($rigaEsplosa[0]);
                $listaCodici[]=$codiceFile;
            }
        }
        fclose($f);
        foreach($listaCodici as $codiceFile) {
            $trovato=false;
            for($i=0; $i<strlen($codice); $i++) {
                for($j=0; $j<strlen($codiceFile); $j++) {
                    if($codice[$i]==$codiceFile[$j]) {
                        $trovato=true;
                    }
                }
            }
            if($trovato) {
                $risultato[]=$codiceFile;
            }
        }
        return $risultato;
    }

    function cercaPerNome($nome) {
        //$inventario[$codice]=array($tipo, $nome, $prezzo, $quantita, $parametro1, $parametro2);
        $inventario=prendiInventario();
        $risultato=array();
        foreach($inventario as $codice => $prodotto) {
            $nomeFile=$prodotto[1];
            $trovato=false;
            for($i=0; $i<strlen($nome); $i++) {
                for($j=0; $j<strlen($nomeFile); $j++) {
                    if($nome[$i]==$nomeFile[$j]) {
                        $trovato=true;
                    }
                }
            }
            if($trovato) {
                $risultato[]=$nomeFile;
            }
        }
        return $risultato;
    }

    function prendiTagValidi() {
        $f=apriFile("../DB/Tag.php", "r");
        $listaTag=array();
        while($riga=trim(fgets($f))) {
            //Tag
            $listaTag[]=$riga;
        }
        fclose($f);
        return $listaTag;
    }

    function prendiConsoleValide() {
        $f=apriFile("../DB/Piattaforme.php", "r");
        $listaConsole=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome, Tipo
            if(count($rigaEsplosa)==2) {
                $nome=trim($rigaEsplosa[0]);    
                $tipo=trim($rigaEsplosa[1]);
                if($tipo=="console") {
                    $listaConsole[]=$nome;
                }
            }
        }
        fclose($f);
        return $listaConsole;
    }

     function prendiStoreValidi() {
        $f=apriFile("../DB/Piattaforme.php", "r");
        $listaStore=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            //Nome, Tipo
            if(count($rigaEsplosa)==2) {
                $nome=trim($rigaEsplosa[0]);    
                $tipo=trim($rigaEsplosa[1]);
                if($tipo=="store") {
                    $listaStore[]=$nome;
                }
            }
        }
        fclose($f);
        return $listaStore;
    }

    function filtraArrayValido($arrayDaFiltrare, $validi) {
        $pulito=array();
        if(!is_array($validi)) $validi=[];
        if(!is_array($arrayDaFiltrare)) {
            $arrayDaFiltrare = [$arrayDaFiltrare];
        }
        foreach($arrayDaFiltrare as $v) {
            if(is_string($v) && in_array($v, $validi)) {
                $pulito[]=$v;
            }
        }
        return $pulito;
    }
    
    function trovaN($array) {
        if(!is_array($array)) return 0;
        return count($array);
    }

?>