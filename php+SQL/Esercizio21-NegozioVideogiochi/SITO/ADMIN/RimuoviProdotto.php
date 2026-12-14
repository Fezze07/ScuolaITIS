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
        <title>Rimuovi Prodotto</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Rimuovi Prodotto</h1>
        <?php
            if(count($inventario)<0) {
                header("location: ../HomepageAdmin.php?err=6");
                die();    
            }
            echo "<h3>Scegli cosa rimuovere :</h3>";
            echo "<form name=formRimuoviProdotto action=RimuoviProdottoControllo.php method=post>";
            //array($tipo, $nome, $prezzo, $quantita, $parametro1, $parametro2)
            foreach($inventario as $codice => $prodotto) {
				$gioco=sostituisciCarattere($prodotto[1], "_", " ");
                $testo="$gioco - con codice prodotto: $codice";
                echo "<div>";
                echo "<input type=checkbox name=prodotti[] value=$codice id=$codice />";
                echo "<label for=$codice>$testo</label>";
                echo "</div>";
            }
            echo "<input type=submit name=rimuovi value=RIMUOVI />";
            echo "</form>";
        ?>
        <a href="../HomepageAdmin.php">HOMEPAGE</a>
    </body>
</html>
