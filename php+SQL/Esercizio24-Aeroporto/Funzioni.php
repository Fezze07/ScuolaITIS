<?php
	function apriFile($nomeFile, $modalita) {
		$f=fopen($nomeFile, $modalita) or die("Errore nell'apertura del file $nomeFile");
		return $f;
	}
	
	function getVoli() {
		$f=apriFile("Voli.php", "r");
		//Salto intestazione
		fgets($f);
		$risultato=array();
		//CodiceVolo#AeroportoPartenza#AeroportoArrivo#Posti#DataPartenza#DurataVolo
		while($riga=trim(fgets($f))) {
			$aereo=explode("#", $riga);
			if(count($aereo)==6) {
				$risultato[]=array( "CodiceVolo" 		=> 	$aereo[0],
									"AeroportoPartenza" => 	$aereo[1],
									"AeroportoArrivo" 	=> 	$aereo[2],
									"Posti" 			=> 	$aereo[3],
									"DataPartenza" 		=> 	$aereo[4],
									"DurataVolo" 		=> 	$aereo[5]
									);
			}
		}
		return $risultato;
	}
	
	function getAeroporti() {
		$f=apriFile("Voli.php", "r");
		//Salto intestazione
		fgets($f);
		$aeroporti=array();
		//CodiceVolo#AeroportoPartenza#AeroportoArrivo#Posti#DataPartenza#DurataVolo
		while($riga=trim(fgets($f))) {
			$aereo=explode("#", $riga);
			if(count($aereo)==6) {
				if(!isPresente($aeroporti, $aereo[1])) {
					$aeroporti[]=$aereo[1];
				}
				if(!isPresente($aeroporti, $aereo[2])) {
					$aeroporti[]=$aereo[2];
				}
			}
		}
		return $aeroporti;
	}
	
	function getAeroportiPartenza($voli) {
		$aeroportiPartenza=array();
		foreach($voli as $volo) {
			if(!isPresente($aeroportiPartenza, $volo["AeroportoPartenza"])) {
				$aeroportiPartenza[]=$volo["AeroportoPartenza"];
			}
		}
		return $aeroportiPartenza;
	}
	
	function getPartenzeFromAeroporto($aeroportoDaCalcolare) {
		$voli=getVoli();
		$partenze=array();
		foreach($voli as $indice => $voli) {
			$aeroportoPartenza=$voli["AeroportoPartenza"];
			$aeroportoArrivo=$voli["AeroportoArrivo"];
			if($aeroportoPartenza==$aeroportoDaCalcolare) {
				$partenze[]=$aeroportoArrivo;
			}
		}
		return $partenze;
	}
	
	function contaVoli($voli) {
		$risultato=array();
		foreach($voli as $volo) {
			//Dichiariamo l'array e se non esite il valore inizializziamo a 0 il conto
			if(!isSet($risultato[$volo["AeroportoPartenza"]])) {
				$risultato[$volo["AeroportoPartenza"]]=array("partenze" => 0, "arrivi" => 0);
			}
			if(!isSet($risultato[$volo["AeroportoArrivo"]])) {
				$risultato[$volo["AeroportoArrivo"]]=array("partenze" => 0, "arrivi" => 0);
			}
			//Aumento i valori
			$risultato[$volo["AeroportoPartenza"]]["partenze"]++;
			$risultato[$volo["AeroportoArrivo"]]["arrivi"]++;
		}
		return $risultato;
	}
	
	function ordinaVoliPerDurata($voli) {
		for($i=0; $i<count($voli)-1; $i++) {
			for($j=$i+1; $j<count($voli); $j++) {
				if($voli[$i]["DurataVolo"]>$voli[$j]["DurataVolo"]) {
					$t=$voli[$i];
					$voli[$i]=$voli[$j];
					$voli[$j]=$t;
				}
			}
		}
		return $voli;
	}
	
	function stampaVolo($volo) {
		//CodiceVolo#AeroportoPartenza#AeroportoArrivo#Posti#DataPartenza#DurataVolo
		$s= "Volo".$volo["CodiceVolo"];
		$s.= " da ".$volo["AeroportoPartenza"];
		$s.= " a ".$volo["AeroportoArrivo"];
		$s.= " con posti".$volo["Posti"];
		$s.= "(".beautifyData($volo["DataPartenza"]).", ".$volo["DurataVolo"].")";
		return $s;
	}
	
	function beautifyData($dataBrutta) {
		$anno=substr($dataBrutta, 0, 4);
		$mese=substr($dataBrutta, 4, 2);
		$giorno=substr($dataBrutta, 6, 2);
		return "$giorno/$mese/$anno";
	}
	
	function isPresente($array, $elemento) {
		foreach($array as $chiave => $valore) {
			if($valore==$elemento) {
				return true;
			}
		}
		return false;
	}
?>