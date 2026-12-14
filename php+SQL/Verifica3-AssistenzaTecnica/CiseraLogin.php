<?php
	/*
	CISERA FEDERICO 5DIT - 04/03/2026
	Si vuole realizzare il software gestionale per unà azienda di assistenza tecnica. 
	Nella piattaforma un utente può effettuare il login o la registrazione
	Una volta effettuato il login viene reindirizzato alla pagina di benvenuto. 
	Il software deve consentire di:
		- Visualizzare la lista delle richieste di assistenza tecnica, 
			raggruppate per stato (in attesa, completata);
		- Selezionare una richiesta di assistenza mediante select 
			e prenderla in carico, modificandone lo stato in completa;
		- Aggiungere una nuova richiesta di assistenza tecnica, 
			specificando una descrizione;
	Le richieste di assistenza tecnica sono memorizzate in un file di testo assistenza.txt, 
	in cui ogni riga è strutturata ID#Descrizione 
	e a ogni utente è associato un file con estensione .assistenza 
	in cui sono elencate le richieste di assistenza tecnica prese in carico da quell’utente
	*/
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<style>
			.err {
				color:red;
			}
		</style>
	</head>
	<body>
		<?php
			session_start();
			require_once "CiseraFunzioni.php";
			if(isSet($_SESSION["nomeUtente"])) {
				header("location: CiseraHomepageClienti.php");
				die();
			}
			echo isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) : "";
		?>
		<h1>Cisera Assistenza - Login</h1>
		<p>Federico, a -> Tecnico, Clara, a ->Cliente</p>
		<h2>Effettua il login qua sotto:</h2>
		<p>
			<form name=formLogin action=CiseraLoginControllo.php method=post >
				<div>
					<label for=nomeUtente>Nome Utente</label>
					<input type=text name=nomeUtente id=nomeUtente 
					<?php
						if(isSet($_REQUEST["nomeUtente"])) {
							$nomeUtente=trim($_REQUEST["nomeUtente"]);
							echo "value=$nomeUtente";
						} else {
							echo "placeholder=\"Inserisci il nome utente\"";
						}
					?>
					required />
				</div>
				<div>
					<label for=password>Password</label>
					<input type=password name=password id=password placeholder="Inserisci la password" required />
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
		</p>
		<h2>Oppure registrati qua sotto:</h2>
		<p>
			<form name=formRegistrazione action=CiseraRegistrazione.php method=post >
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente</label>
					<input type=text name=nomeUtente id=nomeUtenteRegistrazione placeholder="Inserisci il nome utente" required />
				</div>
				<div>
					<label for=passwordRegistrazione>Password</label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required />
				</div>
				<div>
					<label for=confermaPassword>Conferma la password</label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required />
				</div>
				<input type=submit name=registrazione value=REGISTRAZIONE />
			</form>
		</p>
		<a href=CiseraLogout.php>LOGOUT</a>
	</body>
</html>
