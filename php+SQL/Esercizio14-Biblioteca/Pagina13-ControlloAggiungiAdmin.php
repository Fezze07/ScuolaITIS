<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 13 - Controllo Registrazione e Scrittura nel file Amministratori.php
-->

<?php
	require "Funzioni.php";
	
	if(!isSet($_REQUEST["email"])) {
		header("location: Pagina1-Login.php?err=2");
		die();
	} 
	$email=trim($_REQUEST["email"]);
	//Prendi Parametri
    $nome=trim($_REQUEST["nome"]);
    $cognome=trim($_REQUEST["cognome"]);
	$emailForm=trim($_REQUEST["email"]);
	$password=md5(trim($_REQUEST["password"]));
	$confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

	if($password!=$confermaPassword) {
		header("location:Pagina12-AggiungiAdmin.php?email=$email&err=1");
		die();
	}
	
    //Aggiunta al File
    $f=apriFile("Amministratori.php", "a");
    //Ritorna Vero se l'utente esiste gia, Falso se l'utente NON esiste
	if(!cercaUtente($emailForm)) {
		//Aggiungo il livello 0 = Admin
		$testo="\n$nome#$cognome#$emailForm#$password#0";
		fwrite($f, $testo);
		fclose($f);
		header("location:Pagina11-HomepageAdmin.php?email=$email");
		die();
	} 
    fclose($f);
	//Rimando a fare la registrazione perche si è inserito di nuovo la stessa email
	header("location:Pagina12-AggiungiAdmin.php?email=$email&err=2");
	die();
	
?>