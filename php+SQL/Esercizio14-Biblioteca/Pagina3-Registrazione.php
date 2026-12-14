<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 3 - Parametri Registrazione
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Registrazione</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>
		<?php 
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1:
						echo "<h1>Password non corrispondenti!</h1>";
						break;
					case 2:
						echo "<h1>Nome Utente gia presente nel database!</h1>";
						break;	
				}
			}
		?>
		<h1>Biblioteca - Registrazione</h1>
		<p>
			<form name="formLogin" action="Pagina4-ControlloRegistrazione.php" method="post">
                <div>
					<label for="nome">Nome: </label>
					<input type="text" name="nome" id="nome" placeholder="Inserisci il nome" required/>
				</div>
                <div>
					<label for="cognome">Cognome: </label>
					<input type="text" name="cognome" id="cognome" placeholder="Inserisci il cognome" required/>
				</div>		
                <div>
					<label for="email">Email: </label>
					<input type="email" name="email" id="email" placeholder="Inserisci l'email" required/>
				</div>	
				<div>
					<label for="password">Password: </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				<div>
					<label for="confermaPassword">Conferma Password: </label>
					<input type="password" name="confermaPassword" id="confermaPassword" placeholder="Conferma la password" required/>
				</div>
				<input type="submit" name="registrati" value="REGISTRATI" />
			</form>
		</p>
	</body>
</html>