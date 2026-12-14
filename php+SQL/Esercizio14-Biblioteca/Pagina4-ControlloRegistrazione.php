<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 4 - Controllo Registrazione e Scrittura nel file Clienti.php
-->

<?php
	require "Funzioni.php";
	
	if(!isSet($_REQUEST["email"])) {
		header("location: Pagina1-Login.php?err=2");
		die();
	} 
	//Prendi Parametri
    $nome=trim($_REQUEST["nome"]);
    $cognome=trim($_REQUEST["cognome"]);
	$email=trim($_REQUEST["email"]);
	$password=md5(trim($_REQUEST["password"]));
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

	if($password!=$confermaPassword) {
		header("location:Pagina3-Registrazione.php?email=$email&err=1");
		die();
	}
	
    //Aggiunta al File
    $f=apriFile("Clienti.php", "a");
	//Ritorna Vero se l'utente esiste gia, Falso se l'utente NON esiste
	if(!cercaUtente($email)) {
		//Aggiungo il livello 1 = Cliente
		$testo="\n$nome#$cognome#$email#$password#1";
		fwrite($f, $testo);
		fclose($f);
		//Rimando a fare il Login dopo la registrazione
		header("location:Pagina1-Login.php?email=$email");
		die();
	} 
    fclose($f);
	//Rimando a fare la registrazione perche si è inserito di nuovo la stessa email
	header("location:Pagina3-Registrazione.php?email=$email&err=2");
	die();
?>