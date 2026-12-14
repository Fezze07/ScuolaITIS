<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }
    $inventario=prendiInventario();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Visualizza Inventario</title>
    </head>
    <body>
        <h1>Videogiochi Cisera - Inventario</h1>
        <?php
            if(count($inventario)<0) {
                header("location: ../HomepageClienti.php?err=6");
                die();    
            } 
            echo "<h3>L'inventario è formato da :</h3>";
            echo "<ul>";
            //array($tipo, $nome, $prezzo, $quantita, $parametro1, $parametro2)
            foreach($inventario as $codice => $prodotto) {
				$nome=sostituisciCarattere($prodotto[1], "_", " ");
                $testo = "$prodotto[3] x \"$nome\" al costo di  € $prodotto[2] e codice $codice";
                echo "<li>$testo</li>";
            }
            echo "</ul>"; 
        ?>
        <a href="../HomepageClienti.php">HOMEPAGE</a>
    </body>
</html>
