<!--Cisera Federico 5DIT - 21/10/2025
Pagina di controllo Dati -->

<?php
/*Esempio = Nome Utente = Federico Password = pass
Codice 1 = Login Sbagliato
Codice 2 = Accesso Sbagliato*/

if(!isSet($_REQUEST["nomeUtente"])) {
    header("location: Pagina1.php?err=2");
    die();

} else {
    $nomeUtente=$_REQUEST["nomeUtente"];
    $password=md5(trim($_REQUEST["password"]));
	
	$f=fopen("Utenti.php", "r");
	fgets($f); //serve per leggere la prima istruzione <?php die(); 
	
	//Finche ci sono righe cosi
	while($riga= trim(fgets($f))) {
		//Prendo la riga dei file e la divido in base al cancelletto
		$rigaEsplosa=explode("#", $riga);
		//Prendo Dati
		if(count($rigaEsplosa)==2) {
			$utenteRiga=$rigaEsplosa[0];
			$passwordRiga=$rigaEsplosa[1];
			//Verifico i Dati
			if(($nomeUtente==$utenteRiga) && ($password==$passwordRiga)) {
				//Corretto
				fclose($f);
				header("location: Pagina3.php?nomeUtente=$nomeUtente");
				die();
			}
		}
	}
	//Sbagliato
	fclose($f);
	header("location: Pagina1.php?err=1");
	die();
}
?>
