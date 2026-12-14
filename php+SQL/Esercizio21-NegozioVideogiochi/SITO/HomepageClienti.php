<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    }
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Homepage Clienti</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <?php 
            if(isSet($_REQUEST["opzioni"])) {
                $opzioni=$_REQUEST["opzioni"];
                switch($opzioni) {
                    case 1:
                        header("location: CLIENTI/CompraProdotto.php");
                        die();
                    case 2:
                        header("location: CLIENTI/VisualizzaInventario.php");
                        die();
                    default: 
                        header("location: Login.php");
                        die();            
                }
            }
        ?>
        <h1>Videogiochi Cisera - Homepage Clienti</h1>
        <h3>Seleziona cosa vuoi fare qua sotto!</h3>
        <p>
            <form name=opzioniClienti action=HomepageClienti.php method=post>
                <div>
                    <input type=radio name=opzioni id=compraProdotto value=1 checked>
                    <label for=compraProdotto>Compra un prodotto</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=visualizzaInventario value=2>
                    <label for=visualizzaInventario>Visualizza inventario</label>
                </div>
                <input type=submit name=prosegui value=PROSEGUI />
            </form>
        </p>
        <a href="Logout.php">LOGOUT</a>
    </body>
</html>