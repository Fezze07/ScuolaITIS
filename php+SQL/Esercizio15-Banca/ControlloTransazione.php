<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Pagina Controllo Transazione
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Login.php?err=2");
        die();
	}
    require "Funzioni.php";
    //Prendi Parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
	$saldo=trim($_REQUEST["saldo"])+0;
    $valore=trim($_REQUEST["valore"])+0;
	$transazioneArray=$_REQUEST["transazione"];
	$transazione=$transazioneArray[0];
	
    //Creiamo File
    $f=apriFile("Transazioni$nomeUtente.txt", "a");
	switch($transazione) {
        case 1 :
            //Deposito
            $saldo=scriviTransazione($f, $saldo, $valore, 1);
            break;
        case 2 :
            //Prestito
            $saldo=scriviTransazione($f, $saldo, $valore, 2);
            break;    
    }
    header("location: HomepageClienti.php?nomeUtente=$nomeUtente&saldo=$saldo");
    die();
?>