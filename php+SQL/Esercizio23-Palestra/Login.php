<?php
	/*
		CISERA FEDERICO 5DIT - 20/01/2026
		Di ogni utente si conosce nome, cognome, email e password cifrata.
		Sono presenti anche dei personal trainer per i quali si conoscono le stesse caratteristiche
		Il software deve consentire di effettuare una registrazione come cliente.
		Per ogni utente si conosce la data e l'ora di ogni ingresso effettuato.
		Ogni cliente ha a disposizione 20 ingressi, senza reset
		Ogni utente può :
			- selezionare un personal trainer dal quale può venir seguito.
			- entrare in palestra (max 20).
		Ogni personal trainer può visualizzare la lista dei clienti che segue
	*/
	session_start();
	require_once "Funzioni.php";
	echo isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "";
	if(isSet($_SESSION["email"])) {
		$email=$_SESSION["email"];
		$livello=trovaLivelloUtente($email);
		redirectUtente($livello);
	}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<style>
			.err {
				color:red;
			}
		</style>
	</head>
	<body>
		<h1>Palestra Cisera - Login</h1>
		<h3>Inserisci i tuoi dati qui ora:</h3>
		<p>Password = a, Email claraortolan@gmail.com, ciserafederico@gmail.com</p>
		<p>
			<form name=formLogin action=LoginControllo.php method=post>
				<div>
					<label for=email>Email</label>
					<input type=email name=email id=email 
						<?php
							if(isSet($_SESSION["email"])) {
								$email=$_SESSION["email"];
								echo "value=$email";
							} else {
								echo "placeholder=\"Inserisci l'email\"";
							}
						?> required />
				</div>
				<div>
					<label for=password>Password</label>
					<input type=password name=password id=password placeholder="Inserisci la password" />
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
		</p>
		<h3>Oppure registrati qua sotto:</h3>
		<p>
			<form name=formRegistrazione action=Registrazione.php method=post>
				<div>
					<label for=emailRegistrazione>Email</label>
					<input type=email name=email id=emailRegistrazione placeholder="Inserisci l'email" required />
				</div>
				<div>
					<label for=nome>Nome</label>
					<input type=text name=nome id=nome placeholder="Inserisci il nome" required />
				</div>
				<div>
					<label for=cognome>Cognome</label>
					<input type=text name=cognome id=cognome placeholder="Inserisci il cognome" required />
				</div>
				<div>
					<label for=passwordRegistrazione>Password</label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" />
				</div>
				<div>
					<label for=confermaPassword>Conferma password</label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" />
				</div>
				<input type=submit name=registrazione value=REGISTRAZIONE />
			</form>
		</p>
	</body>
</html>