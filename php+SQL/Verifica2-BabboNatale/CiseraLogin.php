<?php
	/*
	Cisera Federico 5DIT 10/12/2025
	Babbo Natale vuole un software per la gestione della distribuzione di regali. 
	Nella piattaforma sono presenti due tipi di utenti:
		Elfo: può aggiungere un elemento alla lista dei bambini o dei regali (se non presente).
		Babbo Natale: può assegnare a un bambino (che non ha ricevuto nessun regalo) 
			un regalo (non assegnato a nessun bambino)
	Il software deve consentire di:
		effettuare il login in modo che l’utente venga reindirizzato alla home page corretta;
		effettuare una registrazione come elfo;
	Babbo Natale in oltre deve poter visualizzare l’assegnamento dei regali ai bambini.
	Devono essere presenti almeno due utent:
		Elfo: nome utente: Elfo, password: PasswordElfo;
		Babbo Natale: nome utente: BabboNatale, password: PasswordNatale;
	L’assegnamento di un bambino al suo regale è presente in un file di testo regali.natale, in cui ogni
	riga è strutturata NomeBambino#Regalo Mentre la lista dei bambini e dei regali sono presenti in due file.txt.
	*/
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<style>
			.errore {
				color: red;
			}
		</style>
	</head>
	<body>
		<?php
			require_once "CiseraFunzioni.php";
			echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
		?>
		<h1>Gestione dei regali di Natale</h1>
		<h2>Accedi per entrare nel programma</h2>
		<p>
			<form name=formLogin action=CiseraLoginControllo.php method=post>
				<div>
					<label for=nomeUtente>Nome Utente:</label>
					<input type=text name=nomeUtente id=nomeUtente placeholder="Inserisci il nome utente" required/>
				</div>
				<div>
					<label for=password>Password:</label>
					<input type=password name=password id=password placeholder="Inserisci la password" required/>
				</div>
				<input type=submit name=login value=LOGIN />
			</form>
		</p>
		<h2>Oppure effettua la registrazione qua sotto:</h2>
		<p>
			<form name=formRegistrazione action=CiseraRegistrazione.php method=post>
				<div>
					<label for=nomeUtenteRegistrazione>Nome Utente:</label>
					<input type=text name=nomeUtente id=nomeUtenteRegistrazione placeholder="Inserisci il nome utente" required/>
				</div>
				<div>
					<label for=passwordRegistrazione>Password:</label>
					<input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required/>
				</div>
				<div>
					<label for=confermaPassword>Conferma la password:</label>
					<input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required/>
				</div>
				<input type=submit name=registrazione value=REGISTRATI />
			</form>
		</p>
	</body>
</html>