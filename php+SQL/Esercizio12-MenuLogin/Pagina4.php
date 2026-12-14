<!-- 
Cisera Federico 5DIT 29/10/2025

Pagina 4 - Resoconto e stampa file scontrino.txt
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    }
	$nomeUtente=trim($_REQUEST["nomeUtente"]);
	
    //Apertura File Menu
    $f=fopen("menu.txt", "r") or die("Errore nell'apertura del file menu.txt");
    $menu=array();
    while($riga=trim(fgets($f))) {
        $rigaEsplosa=explode("#", $riga);
        if(count($rigaEsplosa)==2) {
            $menu[trim($rigaEsplosa[0])]=trim($rigaEsplosa[1]);
        }
    }
    fclose($f);

    function converti($testo) {
        for($i=0; $i<strlen($testo); $i++) {
            if($testo[$i]=='_') {
                $testo[$i]=' ';
            }
        }
        return $testo;
    }

    //Calcolo Totale
    $totale=0;
    $testo="$nomeUtente ha preso :\n";
    foreach($_REQUEST as $piatto => $quantita) {
        if($piatto!="invia") {
            if($quantita!=="" && $quantita+0 !=0) {
                $nomePiatto=converti($piatto);
                $prezzoUnitario=$menu[$nomePiatto];

                $subtotale=($quantita+0)*$prezzoUnitario;
                $totale=$totale+$subtotale;
                $testo=$testo."$quantita x $nomePiatto al costo unitario di $prezzoUnitario €, con totale: $subtotale\n";
            }
        }
    }
    $testo=$testo."\nIl totale é: $totale";

    //Scontrino
    $f=fopen("scontrino.txt", "w") or die("Errore di apertura del file scontrino.txt");
    fwrite($f, $testo);
    fclose($f);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Scontrino</title>
    </head>
    <body>
        <h1>Carrello</h1>
        <p>
            <?php echo "<h2>Il totale é: $totale</h2>"; ?>
        </p>
        <h3>Lo scontrino è stato stampato nel file scontrino.txt</h3>
    </body>
</html>