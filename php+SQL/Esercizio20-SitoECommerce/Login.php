<?php
/*
	CISERA FEDERICO 5DIT - 17/12/2025
	Si vuole gestire un sito di e-commerce
	Ogni utente, una volta effettuato il login all'utente viene presentata una lista di elementi acquistabili.
	L'utente, mediante opportuni campi di input seleziona quali elementi acquistare e li inserisce nel carrello.
	Una volta nel carrello può continuare con gli acquisti oppure concluderli.
	Nel secondo caso gli viene mostrato il totale della spesa.
	I dati sugli articoli sono presenti in un file articoli.negozio le cui righe sono composte da: nomeArticolo#prezzo
*/
	session_start();
	require_once "Funzioni.php";
	(isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
	(isSet($_SESSION["nomeUtente"]) ? header("location: HomepageClienti.php") : "");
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
		<h1>E-commerce Cisera</h1>
		<h2>Effettua il Login: </h2>
		<p>
			<form name=formLogin action=LoginControllo.php method=post>
				<div>
					<label for=nomeUtente>Nome Utente</label>
					<input type=text name=nomeUtente id=nomeUtente 
					<?php 
						if(isSet($_SESSION["nomeUtente"])) {
							$nomeUtente=$_SESSION["nomeUtente"];
							echo "value=$nomeUtente"; 
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?> required/>
				</div>
				<div>
					<label for=password>Password</label>
					<input type=password name=password id=password placeholder="Inserisci la password" required/>
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
		</p>
		<h2>Oppure registrati qua sotto: </h2>
		<p>
			<form name=formRegistrazione action=Registrazione.php method=post>
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente</label>
					<input type=text name=nomeUtente id=nomeUtenteRegistrazione 
					<?php 
						if(isSet($_SESSION["nomeUtente"])) {
							$nomeUtente=$_SESSION["nomeUtente"];
							echo "value=$nomeUtente"; 
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?> required/>
				</div>
				<div>
					<label for=passwordRegistrazione>Password</label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci password" required/>
				</div>
				<div>
					<label for=confermaPassword>Conferma Password</label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required/>
				</div>
				<input type=submit name=registrazione value=REGISTRAZIONE />
			</form>
		</p>
		<a href="Logout.php">LOGOUT</a>
	</body>
</html>