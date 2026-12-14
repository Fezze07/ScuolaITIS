<!-- 
CISERA FEDERICO 5DIT  - 26/11/2025
Si vuole realizzare un software per salvare delle ricette di cucina.
Si ha a disposizione un file contenente la lista degli ingredienti con associato un prezzo
	ES = Farina#0,5
Ogni ricetta avrà un file associato contenente i vari ingredienti nell'ordine in cui vanno inseriti
	ES = Farina, Burro, Marmellata
Il software deve consentire di:
	- cercare una ricetta, e se presente visualizzarla (mostrare tutti gli ingredienti - usare file exist)
	- aggiungere una ricetta (con lista ingredienti variabili, e ingredienti presi dal file lista)
	- visualizzare la ricetta con il costo totale più alto
OPZIONALE 
	- gestire la quantità degli ingredienti (salvare nel file e gestire il costo)
	- parte amministratore che aggiunge gli ingredienti
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<style>
			.errore {
				color: red;
			}
		</style>
	</head>
	<body>
		<?php 
			require_once "Funzioni.php";
			echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
		?>
		<h1>Ricette di Cucina</h1>
		<h2>Esegui il Login : </h2>
		<h4>Amministratori = Federico, Clienti = Clara, Gianluca</h4>
		<p>
			<form name=formLogin action=LoginControllo.php method=post>
				<div>
					<label for=nomeUtente>Nome Utente :</label> 
					<input type =text name=nomeUtente id=nomeUtente
						<?php 
							if(isSet($_REQUEST["nomeUtente"])) {
								$nomeUtente=$_REQUEST["nomeUtente"];
								echo "value=$nomeUtente";
							} else {
								echo "placeholder=\"Inserisci il nome utente\"";
							}
						?> required/>
				</div>
				<div>
					<label for=password>Password : </label>
					<input type=password name=password id=password placeholder="Inserisci la password" required/>
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
			<h2>Oppure registrati qua sotto: </h2>
			<form name=formRegistrazione action=Registrazione.php method=post>
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente :</label> 
					<input type =text name=nomeUtente id=nomeUtenteRegistrazione
						<?php 
							if(isSet($_REQUEST["nomeUtente"])) {
								$nomeUtente=$_REQUEST["nomeUtente"];
								echo "value=$nomeUtente";
							} else {
								echo "placeholder=\"Inserisci il nome utente\"";
							}
						?> required />
				</div>
				<div>
					<label for=passwordRegistrazione>Password : </label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required/>
				</div>
				<div>
					<label for=confermaPassword>Conferma la password : </label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required/>
				</div>
				<input type=submit name=registrazione value=REGISTRATI />
			</form>
		</p>
	</body>
</html>