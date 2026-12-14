<!-- 
Cisera Federico 5DIT 22/10/2025
Verifica di Informatica 
--->

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<!-- Fogli di Stile -->
		<style>
			<a href="stili.css">
		</style>
	</head>
	
	<body>
		<?php
			//Gestione Errori
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1:
						echo "<h1>Codice 1: Errore di Login!</h1>";
						break;
					case 2:
						echo "<h1>Codice 2: Errore di Accesso!</h1>";
						break;
					case 4:
						echo "<h1>Codice 4: Non hai ricaricato i soldi!</h1>";
						break;	
					default:
						echo "<h1>Errore inatteso!</h1>";
						break;						
				}
			}
		?>
		
		<h1>Gestionale Banca</h1>
		<h3>Inserisci i tuoi dati per continuare!</h3>
		
		<!-- Form Login -->
		<p>
			<form name="formLogin" action="Cisera2.php" method="post">
				<div>
					<label for="nomeUtente">Nome Utente:</label>
					<input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il Nome Utente"/>
				</div>
				
				<div>
					<label for="password">Password:</label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password"/>
				</div>
				
				<input type="submit" name="invia" value="Invia"/>
			</form>
		</p>
		
	</body>
</html>