<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 19 - Controllo Aggiunta Libro
-->

<?php
	require "Funzioni.php";
	
	if(!isSet($_REQUEST["email"])) {
		header("location: Pagina1-Login.php?err=2");
		die();
	} 
	//Prendi Parametri
	$email=trim($_REQUEST["email"]);
	//ISBN,Titolo,Autore,Anno,Disponibile
    $ISBN=trim($_REQUEST["ISBN"]);
	if(!controllaISBN($ISBN)) {
		$titolo=trim($_REQUEST["titolo"]);
		$autore=trim($_REQUEST["autore"]);
		$anno=trim($_REQUEST["anno"]);
		//Disponibilita = 0 = Disponibile
		$testo="$ISBN#$titolo#$autore#$anno#0\n";
		$f=apriFile("Biblioteca.bib", "a");
		fwrite($f, $testo);
		header("location: Pagina11-HomepageAdmin.php?email=$email");
		fclose($f);
		die();
	}
    header("location: Pagina18-AggiungiLibro.php?email=$email&err=1");
	die();
?>