<?php
	/*CISERA FEDERICO 5DIT  - 26/11/2025
	Prova Sessioni - Login*/
	session_start();
	if(isSet($_SESSION["utente"]["nomeUtente"])) {
		header("location: HomepageClienti.php");
		die();
	}
	session_destroy();
?>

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
		<h1>Test Sessioni</h1>
		<h2>Esegui il Login : </h2>
		<h4>Clienti = Clara, Federico</h4>
		<p>
			<form name=formLogin action=LoginControllo.php method=post>
				<div>
					<label for=nomeUtente>Nome Utente :</label> 
					<input type =text name=nomeUtente id=nomeUtente placeholder="Inserisci il nome utente" required />
				</div>
				<div>
					<label for=password>Password : </label>
					<input type=password name=password id=password placeholder="Inserisci la password" required />
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
			<h2>Oppure registrati qua sotto: </h2>
			<form name=formRegistrazione action=Registrazione.php method=post>
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente :</label> 
					<input type =text name=nomeUtente id=nomeUtenteRegistrazione placeholder="Inserisci il nome utente" required />
				</div>
				<div>
					<label for=passwordRegistrazione>Password : </label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required />
				</div>
				<div>
					<label for=confermaPassword>Conferma la password : </label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required />
				</div>
				<input type=submit name=registrazione value=REGISTRATI />
			</form>
		</p>
	</body>
</html>