<?php
	session_start();
	require_once "funzioni.php";
	if(isSet($_REQUEST["err"])) {
		echo controlloErrori($_REQUEST["err"]);
	}	
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<style>
			.err {
				color:red;
			}
			.success {
				color:green;
			}
		</style>
	</head>
	<body>
		<h3>Login:</h3>
		<form name=formDiLogin method=post action=loginControllo.php >
			<div>
				<label for="nomeUtente">Nome Utente:</label>
				<input type=text name=nomeUtente id=nomeUtente required />
			</div>
			<div>
				<label for="password">Password:</label>
				<input type=password name=password id=password required />
			</div>
			<div>
				<input type=submit name=invia value=invia />
			</div>
		</form>
		
		<h3>Registrati:</h3>
		<form name=formRegistrazione method=post action=registrazioneControllo.php >
			<div>
				<label for="nomeUtenteRegistrazione">Nome Utente:</label>
				<input type=text name=nomeUtente id=nomeUtenteRegistrazione required />
			</div>
			<div>
				<label for="nome">Nome:</label>
				<input type=text name=nome id=nome required />
			</div>
			<div>
				<label for="passwordRegistrazione">Password:</label>
				<input type=password name=password id=passwordRegistrazione required />
			</div>
			<div>
				<label for="confPassword">Conferma Password:</label>
				<input type=password name=confPassword id=confPassword required />
			</div>
			<div>
				<input type=submit name=registrazione value=registrazione />
			</div>
		</form>
	</body>
</html>