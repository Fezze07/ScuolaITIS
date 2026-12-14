<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Homepage Cliente
L'utente puo: 
 - effettuare un deposito
 - effetturare un prelievo
 - visualizzare lo storico delle sue transazioni, compreso il saldo attuale
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Cliente</title>
	</head>
	<body>
		<?php
			if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Login.php?err=2");
                die();
            }
            $nomeUtente=trim($_REQUEST["nomeUtente"]);
			//Saldo
			if(isSet($_REQUEST["saldo"])) {
				$saldo=trim($_REQUEST["saldo"])+0;
			} else {
				$saldo=0;
			}
            if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1: 
						echo "<h1>CODICE 1 = Non hai ancora effettuato un'operazione!</h1>";
						break;
				}
			}
		?>
		
		<h1>Pannello di <?php echo $nomeUtente;?> </h1>
		<h2><?php echo "Il tuo saldo corrente é : $saldo €";?> </h2>
		<!-- Funzionalità -->
		<p>
			<form name="azione" action="ControlloTransazione.php" method="post">
				<h4>Indica cosa vuoi fare</h4>
				<div>
					<input type="radio" name="transazione[]" id="deposito" value="1"/>
					<label for="deposito">Deposito</label>
				</div>
				<div>
					<input type="radio" name="transazione[]" id="prestito" value="2" checked/>
					<label for="prestito">Prestito</label>
				</div>
				<div>
					<label for="valore">Valore</label>
					<input type="number" name="valore" id="valore" min="0" max="5000" required/>
				</div>
				<input type="hidden" name="saldo" value="<?php echo $saldo; ?>"/>
				<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
				<input type="submit" name="invia" value="INVIA">
			</form>
		</p>
		
		<p>Vuoi vedere lo storico delle transazioni? ->
			<a href="Storico.php?<?php echo "nomeUtente=$nomeUtente&saldo=$saldo"; ?>">Storico</a> 
		</p>
	</body>
</html>