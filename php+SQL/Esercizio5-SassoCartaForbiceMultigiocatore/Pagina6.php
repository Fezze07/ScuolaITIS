<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 5 - Vista Prima Vittoria + Totale Vittorie + Scelta Giocatore 2  -->

<!DOCTYPE html>
<html>
    <head>
        <title>Scelta Giocatore 2</title>
    </head>

    <body>
        <?php
            if(!isSet($_REQUEST["nomeUtente1"])) {
                header("location: Pagina1.php?err=2");
                die();
            } else {
                //Prendi Dati
                $nomeUtente1=$_REQUEST["nomeUtente1"];
                $nomeUtente2=$_REQUEST["nomeUtente2"];
                $vinteGiocatore1=$_REQUEST["vinteGiocatore1"];
                $vinteGiocatore2=$_REQUEST["vinteGiocatore2"];
                $numPartita=$_REQUEST["numPartita"];
				
				$risultato=$_REQUEST["risultato"];
				echo "<h1>$risultato</h1>";

                //Prendi Scelta Giocatore 1
                $sceltaGiocatore1=$_REQUEST["gioco"];

                if($numPartita==1) {
                    echo "<h2>Risultato dopo 1 partita :</h2>";
                    echo "<h3>$nomeUtente1 : $vinteGiocatore1 - $nomeUtente2 : $vinteGiocatore2 </h3>";
                } else {
                    echo "<h2>Risultato dopo $numPartita partite :</h2>";
                    echo "<h3>$nomeUtente1 : $vinteGiocatore1 - $nomeUtente2 : $vinteGiocatore2 </h3>";
                }
            }
        ?>
        <p>
            <form name="GiocoGiocatore1" action="Pagina7.php" method="post">
                <div>
                    <p>Scegli un'opzione per continuare la partita <?php echo $nomeUtente2 ?> : </p>

                    <input type="radio" name="gioco" id="sasso" value="sasso" checked/>
                    <label for="sasso">Sasso</label>
                    <input type="radio" name="gioco" id="carta" value="carta" />
                    <label for="sasso">Carta</label>
                    <input type="radio" name="gioco" id="forbice" value="forbice" />
                    <label for="sasso">Forbice</label>

                    <input type="hidden" name="nomeUtente1" value="<?php echo $nomeUtente1; ?>"/>
                    <input type="hidden" name="nomeUtente2" value="<?php echo $nomeUtente2; ?>"/>
                    <input type="hidden" name="vinteGiocatore1" value="<?php echo $vinteGiocatore1; ?>"/>
                    <input type="hidden" name="vinteGiocatore2" value="<?php echo $vinteGiocatore2; ?>"/>
                    <input type="hidden" name="numPartita" value="<?php echo $numPartita; ?>"/>
                    <input type="hidden" name="sceltaGiocatore1" value="<?php echo $sceltaGiocatore1; ?>"/>

                </div>
                <input type="submit" name="invia" value="Invia"/>
            </form>
        </p>
    </body>
</html>