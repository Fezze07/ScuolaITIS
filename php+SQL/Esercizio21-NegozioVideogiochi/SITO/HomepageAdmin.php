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
        <title>Homepage Admin</title>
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
                        header("location: ADMIN/AggiungiProdotto.php");
                        die();
                    case 2:
                        header("location: ADMIN/RimuoviProdotto.php");
                        die();
                    case 3:
                        header("location: ADMIN/CercaProdotto.php");
                        die();   
                    case 4:
                        header("location: ADMIN/RegistraVendita.php");
                        die();   
                    case 5:
                        header("location: ADMIN/visualizzaInventario.php");
                        die();
                    case 6:
                        header("location: ADMIN/AggiungiAmministratore.php");
                        die();    
                    default: 
                        header("location: Login.php");
                        die();            
                }
            }
        ?>
        <h1>Videogiochi Cisera - Homepage Admin</h1>
        <h3>Seleziona cosa vuoi fare qua sotto!</h3>
        <p>
            <form name=opzioniAdmin action=HomepageAdmin.php method=post>
                <div>
                    <input type=radio name=opzioni id=aggiungiProdotto value=1 checked>
                    <label for=aggiungiProdotto>Aggiungi un prodotto</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=rimuoviProdotto value=2>
                    <label for=rimuoviProdotto>Rimuovi un prodotto</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=cercaProdotto value=3>
                    <label for=cercaProdotto>Cerca un prodotto</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=registraVendita value=4>
                    <label for=registraVendita>Registra una vendita</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=visualizzaInventario value=5>
                    <label for=visualizzaInventario>Visualizza l'intero inventario</label>
                </div>
                <div>
                    <input type=radio name=opzioni id=aggiungiAmministratore value=6>
                    <label for=aggiungiAmministratore>Aggiungi un amministratore</label>
                </div>
                <input type=submit name=prosegui value=PROSEGUI />
            </form>
        </p>
        <h3>Il valore totale del magazzino é : 
            <?php 
                $totale=stampaValoreTotaleInventario(); 
                echo "€ $totale ";
            ?> </h3>
        <a href="Logout.php">LOGOUT</a>
    </body>
</html>