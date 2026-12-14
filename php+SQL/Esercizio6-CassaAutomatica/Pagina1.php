<!-- 
CISERA FEDERICO 5DIT - 15/10/2025
Gestisco una cassiera, con articoli inseriti dinamicamente da form.
Per ogni articolo inserire nome, quantita e prezzo. 
Se il totale è maggiore di 100 euro, applica uno sconto del 20%.

Pagina 1 -> Login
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
						echo "<h1> Codice 1: Errore di Login </h1>";
						break;
					case 2: 
						echo "<h1> Codice 2: Errore di Accesso </h1>";
						break;	
					default: 
						echo "<h1> Errore generico </h1>";
						break;	
				}
			}
		?>
		<h1>Benvenuto alla Cassa di Federico!</h1>
		<p>Nome Utente=Cisera Password=Password</p>
		
		<p>
			<form name="formLogin" action="Pagina2.php" method="post">
				<div>
					<label for="nomeUtente">Nome Utente : </label>
					<input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il nome" required/>
				</div>
				<div>
					<label for="password">Password : </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				<input type="submit" name="invia" value="Invia"/>
			</form>
		</p>
	</body>
</html>