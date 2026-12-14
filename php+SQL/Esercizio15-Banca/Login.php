<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Si vuole gestire una banca
Gli utenti si registrano mediante nomi utenti e password.
Nel sistema sono presenti almeno due amministratori.
L'utente puo: 
 - effettuare un deposito
 - effetturare un prelievo
 - visualizzare lo storico delle sue transazioni, compreso il saldo attuale
Gli amministratori possono:
 - visualizzare la lista degli utenti ordinata per saldo crescente/decrescente
 
Di ogni transazione devo conoscere la data e l'ora (funzione php per chiedere la data al server)
I dati devono essere nel file di ogni utente: data#importo 
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
	</head>
	<body>
		<?php
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1: 
						echo "<h1>CODICE 1 = Errore di Login!</h1>";
						break;
					case 2: 
						echo "<h1>CODICE 2 = Errore di Accesso!</h1>";
						break;
					default:
						echo "<h1>Errore generico!</h1>";
						break;
				}
			}
		?>
		
		<h1>Banca Cisera</h1>
		<h3>Effettua il Login per accedere a tutte le funzioni</h3>
		<p>Amministratori = Federico, Luca --- Clienti = Clara, Gianluca, Khadim </p>
		<p>
			<form name="formLogin" action="ControlloLogin.php" method="post">
				<div>
					<label for="nomeUtente">Nome Utente: </label>
					<input type="text" name="nomeUtente" id="nomeUtente" required
					<?php 
						if(isSet($_REQUEST["nomeUtente"])) {
							$nomeUtente=$_REQUEST["nomeUtente"];
							echo "value=\"$nomeUtente\"";
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?> />
				</div>
				<div>
					<label for="password">Password: </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				<div>
					Non sei registrato? Fallo subito!
					<a href="Registrazione.php">Registrati qui!</a>
				</div>
				<div>
					<input type="submit" name="login" value="LOGIN"/>
				</div>
			</form>
		</p>	
	</body>
</html>