<!-- 
CISERA FEDERICO 5DIT - 15/10/2025

Pagina 3 -> Benvenuto + Lista non Ordinata di 5 campi con nome, prezzo e quantita
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Aggiungi alla lista</title>
	</head>
	
	<body>
		<?php
			if(!isSet($_REQUEST["nomeUtente"])) {
			header("location: Pagina1.php?err=2");
			die();
		} else {
			
			if(isSet($_REQUEST["err"])) {
				echo "<h1>Errore nella compilazione del carrello!</h1>";
			}
			//prendi parametri
			$nomeUtente=$_REQUEST["nomeUtente"];
			echo "<h1> Benvenuto $nomeUtente! </h1>";
		}
		?>
		
		<h3>Inserisci i prodotti con prezzo e quantita per proseguire! </h3>
		<h2>Carrello </h2>
		
		
		<form name="carrello" action="Pagina4.php" method="post">
			<ul>
				<!-- Articolo 1 -->
				<li>
					<label for="nomeArt1">Articolo 1: </label>
					<input type="text" name="nomeArt1" id="nomeArt1" placeholder="Inserisci il nome"/>
					<label for="prezzoArt1">Prezzo (€): </label>
					<input type="number" name="prezzoArt1" min="0" step="0.01" placeholder="€"/>
					<label for="quantitaArt1">Quantita: </label>
					<input type="number" name="quantitaArt1" min="0" step="1" placeholder="Quantita"/>
				</li>
				
				<!-- Articolo 2 -->
				<li>
					<label for="nomeArt2">Articolo 2: </label>
					<input type="text" name="nomeArt2" id="nomeArt2" placeholder="Inserisci il nome"/>
					<label for="prezzoArt2">Prezzo (€): </label>
					<input type="number" name="prezzoArt2" min="0" step="0.01" placeholder="€"/>
					<label for="quantitaArt2">Quantita: </label>
					<input type="number" name="quantitaArt2" min="0" step="1" placeholder="Quantita"/>
				</li>
				
				<!-- Articolo 3 -->
				<li>
					<label for="nomeArt3">Articolo 3: </label>
					<input type="text" name="nomeArt3" id="nomeArt3" placeholder="Inserisci il nome"/>
					<label for="prezzoArt3">Prezzo (€): </label>
					<input type="number" name="prezzoArt3" min="0" step="0.01" placeholder="€"/>
					<label for="quantitaArt3">Quantita: </label>
					<input type="number" name="quantitaArt3" min="0" step="1" placeholder="Quantita"/>
				</li>
				
				<!-- Articolo 4 -->
				<li>
					<label for="nomeArt4">Articolo 4: </label>
					<input type="text" name="nomeArt4" id="nomeArt4" placeholder="Inserisci il nome"/>
					<label for="prezzoArt4">Prezzo (€): </label>
					<input type="number" name="prezzoArt4" min="0" step="0.01" placeholder="€"/>
					<label for="quantitaArt4">Quantita: </label>
					<input type="number" name="quantitaArt4" min="0" step="1" placeholder="Quantita"/>
				</li>
				
				<!-- Articolo 5 -->
				<li>
					<label for="nomeArt5">Articolo 5: </label>
					<input type="text" name="nomeArt5" id="nomeArt5" placeholder="Inserisci il nome"/>
					<label for="prezzoArt5">Prezzo (€): </label>
					<input type="number" name="prezzoArt5" min="0" step="0.01" placeholder="€"/>
					<label for="quantitaArt5">Quantita: </label>
					<input type="number" name="quantitaArt5" min="0" step="1" placeholder="Quantita"/>
				</li>
			</ul>
			<!-- Nome Utente -->
			<input type="hidden" name="nomeUtente" value=" <?php echo $nomeUtente; ?> "/>
				
			<h2> Conferma </h2>
			<input type="submit" name="invia" value="Invia"/>
		</form>
		
	</body>
</html>