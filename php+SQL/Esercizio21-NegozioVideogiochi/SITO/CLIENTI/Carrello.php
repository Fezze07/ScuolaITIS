<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
    //Parametri
    $codiceProdotto=trim($_REQUEST["codiceProdotto"]) ?? "";
    $quantita=trim($_REQUEST["quantita"])+0 ?? 0;
    //Metti come parametro in sessione la lista
    $listaProdotti=$_SESSION["listaProdotti"] ?? array();
    $listaProdotti[$codiceProdotto]+=$quantita;
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Carrello</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Carrello</h1>
        <h3>Conferma i dati inseriti</h3>
        <ul>
            <?php
                $totale=0;
                foreach($listaProdotti as $codice => $quantita) {
                    $tipo=getTipoDaCodice($codice);
                    $sconto=getSconti($tipo, $quantita);
                    $prezzo=calcolaPrezzo($codice, $quantita);
                    if($sconto!=-1) {
                        $risparmio=($prezzo*$sconto)/100;
                        $prezzoScontato=$prezzo-$risparmio;
                        $totale+=$prezzoScontato;
                        echo "<li>$quantita x $codice = €$prezzo - (applicabile sconto del $sconto% -> €$prezzoScontato)</li>";
                    } else {
                        $totale+=$prezzo;
                        echo "<li>$quantita x $codice = €$prezzo</li>";
                    }
                }
                $_SESSION["listaProdotti"]=$listaProdotti;
            ?>
        </ul>
        <h4>Il totale del carrello è: €<?php echo $totale; ?> </h4>
        <div>
            <a href="CarrelloControllo.php">CONFERMA ACQUISTO</a>
            <a href="CompraProdotto.php">AGGIUNGI PRODOTTO</a>
        </div>
        <div>
            <a href="ResetCarrello.php">RESET CARRELLO</a>
            <a href="../HomepageClienti.php">HOMEPAGE</a>
        </div>
    </body>
</html>
