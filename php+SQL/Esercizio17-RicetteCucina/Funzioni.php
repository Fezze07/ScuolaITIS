<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->

<?php
    function stampaErrore($err) {
        echo "<p class=errore>";
        switch($err) {
            case 1: 
                echo "COD 1 = Errore di Login";
                break;
            case 2: 
                echo "COD 2 = Errore di Accesso";
                break;    
            case 3: 
                echo "COD 3 = Le password non corrispondono";
                break; 
            case 4: 
                echo "COD 4 = Nome utente gia presente nel db";
                break;    
            case 5: 
                echo "COD 5 = La ricetta non esiste";
                break;   
            case 6: 
                echo "COD 6 = Devi mettere almeno un ingrediente nella ricetta";
                break;   
            case 7: 
                echo "COD 7 = Esiste già un ricetta con lo stesso nome";
                break; 
			case 8: 
                echo "COD 8 = Esiste già un ingrediente con lo stesso nome";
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

    function verificaLogin($nomeUtente, $password) {
        //File Clienti
        $f=apriFile("Clienti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==3) {
                //NomeUtente/Password/Livello
                $nomeUtenteFile=trim($rigaEsplosa[0]);
                $passwordFile=trim($rigaEsplosa[1]);
                if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
                    $livello=trim($rigaEsplosa[2])+0;
                    fclose($f);
                    return $livello;
                }
            }     
        }
        fclose($f);
        //File Amministratori
        $f=apriFile("Amministratori.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==3) {
                //NomeUtente/Password/Livello
                $nomeUtenteFile=trim($rigaEsplosa[0]);
                $passwordFile=trim($rigaEsplosa[1]);
                if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
                    $livello=trim($rigaEsplosa[2])+0;
                    fclose($f);
                    return $livello;
                }
            }     
        }
        fclose($f);
        return -1;
    }

    function verificaUtente($nomeUtenteCercare) {
        //File Clienti
        $f=apriFile("Clienti.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==3) {
                //NomeUtente/Password/Livello
                $nomeUtente=trim($rigaEsplosa[0]);
                if(($nomeUtente==$nomeUtenteCercare)) {
                    fclose($f);
                    return true;
                }
            }     
        }
        fclose($f);
        //File Amministratori
        $f=apriFile("Amministratori.php", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==3) {
                //NomeUtente/Password/Livello
                $nomeUtente=trim($rigaEsplosa[0]);
                if(($nomeUtente==$nomeUtenteCercare)) {
                    fclose($f);
                    return true;
                }
            }     
        }
        fclose($f);
        return false;
    }

    function aggiungiUtente($nomeUtente, $password, $livello) {
        if($livello==1) {
            $f=apriFile("Clienti.php", "a");
        } else {
            $f=apriFile("Amministratori.php", "a");
        }
        $testo="\n$nomeUtente#$password#$livello";
        fwrite($f, $testo);
        fclose($f);
    }

    function prendiListaIngredienti() {
        $f=apriFile("Ingredienti.txt", "r");
        $listaIngredienti=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==2) {
                //Nome#Prezzo
                $nome=trim($rigaEsplosa[0]);
                $prezzo=trim($rigaEsplosa[1]);
                $listaIngredienti[$nome]=$prezzo;
            }     
        }
        fclose($f);
        return $listaIngredienti;
    }

    function prendiListaRicette() {
        $f=apriFile("Ricette.txt", "r");
        $listaRicette=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==1) {
                //Nome
                $nome=trim($rigaEsplosa[0]);
                $listaRicette[]=$nome;
            }     
        }
        fclose($f);
        return $listaRicette;
    }

    function verificaRicetta($ricettaDaCercare) {
        $f=apriFile("Ricette.txt", "r");
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==1) {
                //Nome
                $ricetta=trim($rigaEsplosa[0]);
                if(($ricetta==$ricettaDaCercare)) {
                    fclose($f);
                    return true;
                }
            }     
        }
        return false;
    }

    function prendiIngredientiRicetta($ricetta) {
        $f=apriFile("Ricette/$ricetta.txt", "r");
        $listaIngredienti=array();
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==2) {
                //Nome#Quantita
                $nome=trim($rigaEsplosa[0]);
                $quantita=trim($rigaEsplosa[1]);
                $listaIngredienti[$nome]=$quantita;
            }     
        }
        fclose($f);
        return $listaIngredienti;
    }
	
    function creaRicetta($nome, $ingredienti) {
        //Aggiungi al file indice
        $f=apriFile("Ricette.txt", "a");
        fwrite($f, "\n$nome");
        fclose($f);
        //Crea il file nomeRicetta.txt
        $f=apriFile("Ricette/$nome.txt", "w");
        foreach($ingredienti as $indice => $quantita) {
            if($quantita!="") {
                //Nome#Quantita
                $nome=trovaNomeIngrediente($indice);
                $testo="$nome#$quantita";
                fwrite($f, "$testo\n");
            }
        }
        fclose($f);
    }

    function trovaNomeIngrediente($indiceDaCercare) {
        $f=apriFile("Ingredienti.txt", "r");
        $listaIngredienti=array();
        $indice=0;
        while($riga=trim(fgets($f))) {
            $rigaEsplosa=explode("#", $riga);
            if(count($rigaEsplosa)==2) {
                //Nome#Prezzo
                $nome=trim($rigaEsplosa[0]);
                $listaIngredienti[$indice]=$nome;
                $indice++;
            }     
        }
        fclose($f);
        foreach($listaIngredienti as $indice => $nome) {
            if($indice==$indiceDaCercare) {
                return $nome;
            }
        }
    }
	
	function trovaRicettaCostosa($listaRicette) {
		//Ingrediente#Prezzo
		$prezzoIngredienti=prendiListaIngredienti();
		$costoTotale=array();
		foreach($listaRicette as $indice => $nome) {
			//Ingrediente#Quantita
			$quantitaRicette=prendiIngredientiRicetta($nome);
			$costo=0;
			foreach($quantitaRicette as $ingrediente => $quantita) {
				$prezzo=$prezzoIngredienti[$ingrediente];
				$costo+= $prezzo*$quantita;
			}
			$costoTotale[$nome]=$costo;
		}
		return $costoTotale;
	}
	
	function aggiungiIngrediente($ingrediente, $prezzo) {
		$f=apriFile("Ingredienti.txt", "a");
        //Ingrediente#Prezzo
		$testo="$ingrediente#$prezzo";
		fwrite($f, "\n$testo");
        fclose($f);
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
?>