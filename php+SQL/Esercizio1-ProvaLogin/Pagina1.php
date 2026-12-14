<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Partenza (1)</title>
	</head>
	<body>
		<?php
			if(isSet($_REQUEST["err"])) {
				switch($_REQUEST["err"]) {
					case 1: 
						echo "<p>Errore di Login</p>";
						break;
					case 2: 
						echo "<p>Errore di Accesso</p>";
						break;
					default:
						echo "<p>Errore Generico</p>";
						break;
				}
			} 
		?>
	
		<form name = "formDiProva" action= "Pagina2.php" method="get">
			<label for = "nomeUtente"> Nome Utente: </label>
			<input type = "text" name = "nomeUtente" id = "nomeUtente" placeholder = "Digita il tuo Nome Utente" required/>
			
			<label for = "password"> Password: </label>
			<input type = "password" name = "password" id = "password" placeholder = "Digita la tua Password" required/>
			
			<input type = "submit" name = "invia" value="Login" />
		</form>
	</body>
</html>