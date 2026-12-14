<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Pagina Registrazione
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Registrazione</title>
	</head>
	<body>
		<?php
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1: 
						echo "<h1>CODICE 1 = Password non corrispondenti</h1>";
						break;
					case 2: 
						echo "<h1>CODICE 2 = Nome Utente già presente nel database!</h1>";
						break;
					default:
						echo "<h1>Errore generico!</h1>";
						break;
				}
			}
		?>
		
		<h1>Banca Cisera</h1>
		<h3>Registrati qui sotto: </h3>
		<p>
			<form name="formLogin" action="ControlloRegistrazione.php" method="post">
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
					<label for="confermaPassword">Conferma Password: </label>
					<input type="password" name="confermaPassword" id="confermaPassword" placeholder="Conferma la password" required/>
				</div>
				<input type="submit" name="registrazione" value="REGISTRAZIONE"/>
			</form>
		</p>	
	</body>
</html>