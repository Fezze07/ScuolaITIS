<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 12 - Parametri Registrazione Amministratore
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Registrazione</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>	
		<h1>Biblioteca - Registrazione</h1>
		<?php
			if(!isSet($_REQUEST["email"])) {
				header("location: Pagina1-Login.php?err=2");
				die();
			} 
			$email=$_REQUEST["email"];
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
		<p>
			<form name="formRegistrazioneAdmin" action="Pagina13-ControlloAggiungiAdmin.php" method="post">
                <div>
					<label for="nome">Nome: </label>
					<input type="text" name="nome" id="nome" placeholder="Inserisci il nome" required/>
				</div>
                <div>
					<label for="cognome">Cognome: </label>
					<input type="text" name="cognome" id="cognome" placeholder="Inserisci il cognome" required/>
				</div>		
                <div>
					<label for="emailForm">Email: </label>
					<input type="email" name="emailForm" id="emailForm" placeholder="Inserisci l'email" required/>
				</div>	
				<div>
					<label for="password">Password: </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				<div>
					<label for="confermaPassword">Conferma Password: </label>
					<input type="password" name="confermaPassword" id="confermaPassword" placeholder="Conferma la password" required/>
				</div>
				<input type="hidden" name="email" value="<?php echo $email; ?>"/>
				<input type="submit" name="registrati" value="REGISTRATI" />
			</form>
		</p>
	</body>
</html>