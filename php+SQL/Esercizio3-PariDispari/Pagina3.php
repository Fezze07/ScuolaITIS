<!--Cisera Federico 5DIT - 03/10/2025
Pagina 3 - Scelta Dati -->

<!DOCTYPE html>
<html>
    <head>
        <title>Pari/Dispari</title>
    </head>
    <body>
        <?php
            if(isSet($_REQUEST["nomeUtente"])) {
                $nomeUtente=$_REQUEST["nomeUtente"];
                echo "<p>Scegli Pari o Dispari $nomeUtente!</p>";
            } else {
                header("location: Pagina1.php?err=2");
				die();
            }
        ?>
        <form name="FormPariDispari" action="Pagina4.php" method="post">
            <label for="numero">Numero :</label>
            <input type="text" name="numero" id="numero" placeholder="Numero da 1 a 5" required/>
            <div>    
                <input type="radio" name="gioco" id="pari" value="pari" checked/>
                <label for="pari">Pari</label>
            </div>
            <div>
                <input type="radio" name="gioco" id="dispari" value="dispari"/>
                <label for="dispari">Dispari</label>
            </div>
			<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente ?>"/>
            <input type="submit" id="invia" value="Invia"/>
        </form>
    </body>
</html>