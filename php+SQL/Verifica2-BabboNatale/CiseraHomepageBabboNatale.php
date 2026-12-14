<?php
	/*
	Cisera Federico 5DIT 10/12/2025
	Babbo Natale vuole un software per la gestione della distribuzione di regali.
	Nella piattaforma sono presenti due tipi di utenti:
		Elfo: può aggiungere un elemento alla lista dei bambini o dei regali (se non presente).
		Babbo Natale: può assegnare a un bambino (che non ha ricevuto nessun regalo) 
			un regalo (non assegnato a nessun bambino)	
	Il software deve consentire di:
		effettuare il login in modo che l’utente venga reindirizzato alla home page corretta;
		effettuare una registrazione come elfo;
	Babbo Natale in oltre deve poter visualizzare l’assegnamento dei regali ai bambini.
	L’assegnamento di un bambino al suo regale è presente in un file di testo regali.natale, in cui ogni
	riga è strutturata NomeBambino#Regalo Mentre la lista dei bambini e dei regali sono presenti in due file.txt.
	*/
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Babbo Natale</title>
		<style>
			.errore {
				color: red;
			}
		</style>
	</head>
	<body>
		<?php
			require_once "CiseraFunzioni.php";
			echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
			$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
		?>
		<h2>I bambini sono: </h2>
		<ul>
			<?php
				$bambini=prendiBambini();
				foreach($bambini as $indice => $bambino) {
					echo "<li>$bambino</li>";
				}
			?>
		</ul>
		<h2>La lista dei regali è: </h2>
		<ul>
			<?php
				$listaRegali=prendiListaRegali();
				foreach($listaRegali as $indice => $regalo) {
					echo "<li>$regalo</li>";
				}
			?>
		</ul>
		<h2>La lista dei regali assegnati è: </h2>
		<ul>
			<?php
				$listaRegaliAssegnat=prendiListaRegaliAssegnati();
				foreach($listaRegaliAssegnat as $nomeBambino => $regalo) {
					echo "<li>$nomeBambino - $regalo</li>";
				}
			?>
		</ul>
		<h2>Assegna ad ogni bambino un regalo!</h2>
		<p>
			<form name=formDonaRegalo action=CiseraHomepageBabboNataleControllo.php method=post>
				<div>
					Seleziona il bambino!
					<select name=scegliBambino >
						<?php
							foreach($bambini as $indice => $bambino) {
								echo "<option name=$bambino value=$bambino />";
							}
						?>
					</select>
				</div>
				<div>
					Seleziona il regalo!
					<select name=scegliRegalo>
						<?php
							foreach($listaRegali as $indice => $regalo) {
								echo "<option name=$regalo value=$regalo />";
							}
						?>
					</select>
				</div>
				<input type=hidden name=nomeUtente value=<?php echo $nomeUtente; ?> />
				<input type=submit name=aggiungiBambino value=AGGIUNGI />
			</form>
		</p>
		
	</body>
</html>