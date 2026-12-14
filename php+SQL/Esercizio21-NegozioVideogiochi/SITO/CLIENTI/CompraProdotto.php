<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
    $inventario=prendiInventario();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Compra Prodotto</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Compra Prodotto</h1>
        <h3>Inserisci i dati per l'acquisto</h3>
        <?php
            if(count($inventario)<0) {
                header("location: ../HomepageClienti.php?err=6");
                die();    
            } 
        ?>
        <p>
            <form name=formAcquisto action=Carrello.php method=post>
                <div>
                    <label for=codiceProdotto>Codice Prodotto</label>
                    <select name=codiceProdotto>
                        <?php
							//array($tipo, $nome, $prezzo, $quantita, $parametro1, $parametro2)
                            foreach($inventario as $codice => $prodotto) {
								$testo=sostituisciCarattere($prodotto[1], "_", " ");
                                echo "<option value=$codice>$testo - con codice $codice</option>";
                            }
                        ?>
                    </select>
                </div>
                <div>
                    <label for=quantita>Quantità</label>
                    <input type=number name=quantita id=quantita placeholder="Inserisci la quantita" min=0 step=1 />
                </div>
                <input type=submit name=carrello value="AGGIUNGI AL CARRELLO" />
            </form>
        </p>
        <a href="../HomepageClienti.php">HOMEPAGE</a>
    </body>
</html>
