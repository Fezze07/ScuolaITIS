<!-- 
Cisera Federico 5DIT 29/10/2025

Pagina 6 - Aggiunta Piatti
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    }
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
    $piatto=trim($_REQUEST["piatto"]);
    $prezzo=trim($_REQUEST["prezzo"]);
    $testo="$piatto#$prezzo\n";

	//Controllo se il piatto esiste
	$f=fopen("menu.txt", "r") or die("Errore nell'apertura del file menu.txt");
	while($riga=trim(fgets($f))) {
		//Prendo solo il Nome
		$nomeNelFile=explode("#", $riga)[0];
		if($nomeNelFile==$piatto) {
			header("location: Pagina5.php?err=1&nomeUtente=$nomeUtente");
			die();
		}
	}
	fclose($f);
	
    //Apertura File Menu
    $f=fopen("menu.txt", "a") or die("Errore nell'apertura del file menu.txt");
    fwrite($f, $testo);
    fclose($f);

    header("location: Pagina5.php?nomeUtente=$nomeUtente");
    die();
?>