<!--Cisera Federico 5DIT - 03/10/2025
Pagina 5 - Scopri chi ha Vinto -->

<!DOCTYPE html>
<html>
    <head>
        <title>Scopri se hai Vinto</title>
    </head>
    <body>
        <?php
		if(!isSet($_REQUEST["nomeUtente"])) {
			header("location: Pagina1.php?err=2");
			die();
		} else {
			$nomeUtente=$_REQUEST["nomeUtente"];		
			$numeroUtente=$_REQUEST["numeroUtente"];
			$sceltaUtente=$_REQUEST["sceltaUtente"];
			$numeroCPU=$_REQUEST["numeroCPU"];
			$sceltaCPU=$_REQUEST["sceltaCPU"];
			$risultato=$_REQUEST["risultato"];
		}
		?>
		
		<p><?php echo $nomeUtente ?> ha scelto: <?php echo $sceltaUtente ?> con il numero <?php echo $numeroUtente?> </p>
		<p>La CPU ha scelto: <?php echo $sceltaCPU ?> con il numero <?php echo $numeroCPU?> </p>
		<h1>Hai <?php echo $risultato?></h1>
		
		<form name="riprova" action="Pagina3.php" method="post">
			<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente ?>"/>
			<input type="submit" name="riprova" value="Riprova"/>
		</form>
		
    </body>
</html>