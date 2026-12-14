<!-- 
Cisera Federico 5DIT 22/10/2025
Verifica di Informatica 
--->

<!DOCTYPE html>
<html>
	<head>
		<title>Gestionale</title>
	</head>
	
	<body>
		<?php
		if(!isSet($_REQUEST["nomeUtente"])) {
			//Se non ha nome utente, redirecto a Cisera1
			header("location: Cisera1.php?err=2");
			die();	
		} else {
			
			//Segnalo Errori
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 3:
						echo "<h1>Codice 3: Credito Insufficiente!</h1>";
						echo "<h3>Effettua un deposito per ritornare in positivo con il saldo!</h3>";
						break;
					default:
						//FallBack
						echo "<h1>Errore inatteso!</h1>";
						break;						
				}
			}
			
			//Prendi parametri
			$nomeUtente=$_REQUEST["nomeUtente"];
			$saldo=$_REQUEST["saldo"];
			echo "<h1>Benvenuto $nomeUtente</h1>";
			echo "<h2>Il tuo saldo è: $saldo</h2>";
			
			//Riepilogo se esiste
			if(isSet($_REQUEST["importo"])) {
				$importo=$_REQUEST["importo"];
				$azione=$_REQUEST["azione"];
				switch($azione) {
					case "togli" :
						echo "<h2>La tua ultima transazione è stata un prelievo di $importo €</h2>";
						break;
					case "aggiungi" :
						echo "<h2>La tua ultima transazione è stata un deposito di $importo €</h2>";
						break;	
				}
			}
			
			//Negativo
			if(isSet($_REQUEST["negativo"])) {
				$negativo=$_REQUEST["negativo"];
			} else {
				//0 = non ha saldo negativo l'operazione, di default
				$negativo=0;
			}
			
		}
		?>
		
		<h3>Modifica qui il tuo saldo:</h3>
		
		<!-- Form Conto -->
		<p>
			<form name="formConto" action="Cisera4.php" method="post">
				<div>
					<label for="importo">Importo:</label>
					<input type="number" name="importo" id="importo" placeholder="Importo" min="0.01" step="0.01" required/>
				</div>
				
				<!-- Radio Button -->
				<div>
					<input type="radio" name="azione" id="azione" value="aggiungi"/>
					<label for="azione">Aggiungi</label>
					
					<input type="radio" name="azione" id="azione" value="togli" checked/>
					<label for="azione">Togli</label>
				</div>
				
				<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
				<input type="hidden" name="saldo" value="<?php echo $saldo; ?>"/>
				<input type="hidden" name="negativo" value="<?php echo $negativo; ?>"/>
				
				<input type="submit" name="esegui" value="Esegui"/>
			</form>
		</p>
		
	</body>
</html>