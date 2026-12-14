<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 1 - Login
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Login</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>
		<?php
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1:
						echo "<h2>CODICE 1 = ERRORE DI LOGIN </h2>";
						break;
					case 2:
						echo "<h2>CODICE 2 = ERRORE DI ACCESSO </h2>";
						break;
					default:
						echo "<h2>ERRORE GENERICO</h2>";
						break;							
				}
			}
		?>
		
		<h1>Biblioteca - Login</h1>
		<p>
			<form name="formLogin" action="Pagina2-ControlloLogin.php" method="post">
				<div>
					<label for="email">Email: </label>
					<input type="email" name="email" id="email" 
					<?php 
						if(isSet($_REQUEST["email"])) { 
							$email=$_REQUEST["email"];
							echo "value=$email"; 
						} else { 
							echo "placeholder=\"Inserisci l'email\""; 
						} 
					?> 
					required/>
				</div>	
				<div>
					<label for="password">Password: </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				<div>
					Non sei ancora registrato? Fallo qui : 
					<a href="Pagina3-Registrazione.php">REGISTRATI</a>
				</div>
				<input type="submit" name="login" value="LOGIN" />
			</form>
		</p>
	</body>
</html>