<!-- Cisera Federico 5DIT - 06/10/2025
Gioco dell'Indovina Numero (l'utente sceglie un numero, il programma gli dice se è maggiore, minore o uguale)
Il programma sceglie numero da 0 a 100. 
Pagina 1 - Login -->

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
						echo "<h1>CODICE 1 = Errore di Login</h1>";
						break;
					case 2: 
						echo "<h1>CODICE 2 = Errore di Accesso</h1>";
						break;
					default: 
						echo "<h1>Errore Generico</h1>";
						break;
				}
			}
		?>
		
		<p>Utente=Federico, Password=pass</p>
		<p>
			<form name="FormLogin" action="Pagina2.php" method="get">
				<label for="nomeUtente">Nome Utente:</label>
				<input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il nome Utente" required/>
				
				<label for="password">Password :</label>
				<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				
				<input type="submit" name="invia" value="Invia"/>
			</form>
		</p>
	</body>
</html>