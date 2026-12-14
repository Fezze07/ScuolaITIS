<!--Cisera Federico 5DIT - 02/10/2025
Pagina di benvenuto -->

<!DOCTYPE html>
<html>
    <head>
        <title> Pagina di Benvenuto </title>
    </head>
    <body>
        <?php
            if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Pagina1.php?err=2");
                die();
            } else {
                $nomeUtente=$_REQUEST["nomeUtente"];
                echo "<h1>Pronto a Giocare a Sasso, Carta, Forbice $nomeUtente?</h1>";
            }
        ?>
        <p>
            <form name="formGioco" action="Pagina4.php" method="get">
				<div class="scelta">
					<input type="radio" name="gioco" id="sasso" value="sasso" checked/>
					<label for="sasso"> Sasso </label>
				</div>
				
				<div class="scelta">
					<input type="radio" name="gioco" id="carta" value="carta" />
					<label for="carta"> Carta </label>
				</div>
				
				<div class="scelta">
					<input type="radio" name="gioco" id="forbice" value="forbice" />
					<label for="forbice"> Forbice </label>
				</div>
                <input type="submit" name="invia" value="Scopri se hai vinto"/>
            </form>
        </p>
    </body>
</html>