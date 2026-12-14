<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }
    echo isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
    $inventario=prendiInventario();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Cerca Prodotto</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Cerca Prodotto</h1>
        <h3>Puoi cercare per codice o per nome</h3>
        <?php
            if(count($inventario)<0) {
                header("location: ../HomepageAdmin.php?err=6");
                die();    
            } 
            if(isSet($_SESSION["risultato"])) {
                $risultato=$_SESSION["risultato"];
                echo "<h4>La ricerca ha dato questi risultati :</h4>";
                echo "<ul>";
                foreach($risultato as $indice => $risultato) {
                    $risultato=sostituisciCarattere($risultato, "_", " ");
                    echo "<li>$risultato</li>";
                }
                echo "</ul>";
                unset($_SESSION["risultato"]);
            }
        ?>
        <p>
            <form name=formCercaCodiceProdotto action=CercaProdottoControllo.php method=post>
                <label for=codiceProdotto>Cerca per codice: </label>
                <input type=search name=codiceProdotto id=codiceProdotto placeholder="Inserisci il codice" required >
                <input type=submit name=cerca value=CERCA />
            </form>
            <form name=formCercaNomeProdotto action=CercaProdottoControllo.php method=post>
                <label for=nomeProdotto>Cerca per nome: </label>
                <input type=search name=nomeProdotto id=nomeProdotto placeholder="Inserisci il nome" required>    
                <input type=submit name=cerca value=CERCA />
            </form>
        </p>
        <a href="../HomepageAdmin.php">HOMEPAGE</a>
    </body>
</html>
