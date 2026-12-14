<?php
	/*
	Cisera Federico 5DIT - 14/01/2025
	Pagina che genera un numero se non è già stato generato
	Richiede in input un numero
	Verifica e restituisce il risultato in pagina 3
	*/
	session_start();
	$numGenerato = $_SESSION["numGenerato"] ?? null;
	$numIndovinato = $_REQUEST["numIndovinato"] ?? null;
	$numTentativi = $_SESSION["numTentativi"] ?? 0;
	$numTentativi++;
	$_SESSION["numTentativi"]=$numTentativi;

	//Array di array (numero tentativi, numero indovinato e risultato)
	$riepilogo = $_SESSION["riepilogo"] ?? array();
	
	//Controllo
	if($numGenerato==$numIndovinato) {
		// 0 -> Indovinato
		$riepilogo[]=array($numTentativi, $numIndovinato, 0);
		$_SESSION["riepilogo"]=$riepilogo;
		header("location: Pagina3.php");
		die();
		
	} else {
		if($numGenerato>$numIndovinato) {
			//Numero generato più piccolo
			$maggiore=false;
			// 1 -> Minore
			$riepilogo[]=array($numTentativi, $numIndovinato, 1);
			$_SESSION["riepilogo"]=$riepilogo;
		} else {
			//Numero generato più grande
			$maggiore=true;
			// 2 -> Maggiore
			$riepilogo[]=array($numTentativi, $numIndovinato, 2);
			$_SESSION["riepilogo"]=$riepilogo;
		}
		$_SESSION["maggiore"]=$maggiore;
		header("location: Pagina1.php");
		die();
	}
?>