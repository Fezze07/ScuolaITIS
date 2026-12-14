<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina 1 - Login
-->

<DOCTYPE html>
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
		<h1>Esercizio Cisera</h1>
		<h3>Inserisci le credenziali per accedere!</h3>
		<h4>Amministratore = Federico, Cliente = Clara, Gianluca</h4>
		<p>
			<!-- LOGIN -->
			<form name=formLogin action=LoginControllo.php method=post>
				<div>
					<label for=nomeUtente>Nome Utente :</label>
					<input type=text name=nomeUtente id=nomeUtente 
					<?php
						if(isSet($_REQUEST["nomeUtente"])) {
							$nomeUtente=$_REQUEST["nomeUtente"];
							echo "value=\"$nomeUtente\"";
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?> required/>
				</div>
				<div>
					<label for=password>Password :</label>
					<input type=password name=password id=password placeholder="Inserisci la password" required/>
				</div>
				<input type=submit name=invia value=LOGIN />
			</form>
			
			<!-- REGISTRAZIONE -->
			<h3>Oppure registrati qua sotto ! </h3>
			<form name=formRegistrazione action=Registrazione.php method=post>
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente :</label>
					<input type=text name=nomeUtente id=nomeUtenteRegistrazione 
					<?php
						if(isSet($_REQUEST["nomeUtente"])) {
							$nomeUtente=$_REQUEST["nomeUtente"];
							echo "value=\"$nomeUtente\"";
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?> required/>
				</div>
				<div>
					<label for=passwordRegistrazione>Password :</label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required/>
				</div>
				<div>
					<label for=confermaPassword>Conferma Password :</label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required/>
				</div>
				<input type=submit name=invia value=REGISTRATI />
			</form>
		</p>
	</body>
</html>