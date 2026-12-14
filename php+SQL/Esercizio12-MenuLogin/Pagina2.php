<!-- 
Cisera Federico 5DIT 29/10/2025

Pagina 2 - Controllo Login da File
-->

<?php 
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Pagina1.php?err=2");
		die();
	}
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
	$password=md5(trim($_REQUEST["password"]));

	//Apro File Utenti.php
	$f=fopen("Utenti.php", "r") or die("Errore nell'apertura del file Utenti.php");
	fgets($f);
	while($riga=trim(fgets($f))) {
		$rigaEsplosa=explode("#", $riga);
		if(count($rigaEsplosa)==3) {
			//Prendi Parametri
			$nomeUtenteFile=trim($rigaEsplosa[0]);
			$passwordFile=trim($rigaEsplosa[1]);
			$livello=trim($rigaEsplosa[2])+0;
			if(($nomeUtente==$nomeUtenteFile) && ($password==$passwordFile)) {
				switch($livello) {
					case 0:
						//Admin
						header("location: Pagina5.php?nomeUtente=$nomeUtente");
						die();
						break;
					case 1:
						//Cliente
						header("location: Pagina3.php?nomeUtente=$nomeUtente");
						die();
						break;
					default:
						//Invalido
						header("location: Pagina1.php?err=3");
						die();
						break;
				}
			}
		}
	}
	fclose($f);
	header("location: Pagina1.php?err=1");
	die();
?>