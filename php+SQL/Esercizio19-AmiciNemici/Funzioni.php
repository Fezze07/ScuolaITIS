<?php
	//CISERA FEDERICO 5DIT -05/12/2025
	function stampaErrore($err) {
		echo "<p class=errore>";
		switch($err) {
			case 1:
				echo "CODICE 1= Il nome esiste già";
				break;
			case 2:
				echo "CODICE 2= Errore di Accesso";
				break;
		}
		echo "</p>";
	}
	
	//AMICO = 0, NEMICO = 1
	function aggiungiPersona($livello) {
		$nome=$_SESSION["nome"] ?? null;
		$lista=$_SESSION["lista"] ?? array();
		switch($livello) {
			case 0: 
				$lista["amici"][]=$nome;
				break;
			case 1: 
				$lista["nemici"][]=$nome;
				break;	
		}
		$_SESSION["lista"]=$lista;
	}
	
	//AMICO = 0, NEMICO = 1
	function cambiaAmicizia($livello) {
		$nome=$_SESSION["nome"] ?? null;
		$lista=$_SESSION["lista"] ?? array();
		$chiaveDaCambiare=null;
		foreach($lista as $chiave => $tipoAmicizia) {
			foreach($tipoAmicizia as $chiaveNomeSessione => $nomeSessione) {
				if($nome==$nomeSessione) {
					$chiaveDaCambiare=$chiaveNomeSessione;
				}
			}
		}
		switch($livello) {
			case 0: 
				$lista["amici"][]=$nome;
				unset($lista["nemici"][$chiaveDaCambiare]);
				break;
			case 1: 
				$lista["nemici"][]=$nome;
				unset($lista["amici"][$chiaveDaCambiare]);
				break;	
		}
		$_SESSION["lista"]=$lista;
	}
	
	function esiste($nome) {
		$lista=$_SESSION["lista"] ?? array();
		foreach($lista as $chiave => $tipoAmicizia) {
			foreach($tipoAmicizia as $chiave => $nomeSessione) {
				if($nome==$nomeSessione) {
					return true;
				}
			}
		}
		return false;
	}
?>