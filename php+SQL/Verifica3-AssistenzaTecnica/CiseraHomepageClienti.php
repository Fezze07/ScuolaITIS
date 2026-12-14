<?php
	/*
	CISERA FEDERICO 5DIT - 04/03/2026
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
		<title>Homepage Clienti</title>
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
			if(!isSet($_SESSION["nomeUtente"])) {
				header("location: CiseraLogin.php?err=2");
				die();
			}
			echo isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) : "";
		?>
		<h1>Cisera Assistenza - Homepage Clienti</h1>
		<h2>Aggiungi una richiesta di assistenza qua sotto:</h2>
		<p>
			<form name=formRichiesta action=CiseraRichiediRichiesta.php method=post >
				<div>
					<label for=descrizione>Descrivi brevemente il problema</label>
					<input type=text name=descrizione id=descrizione placeholder="Inserisci il problema" required />
				</div>
				<input type=submit name=richiedi value=RICHIEDI />
			</form>
		</p>
		<a href=CiseraLogout.php>LOGOUT</a>
	</body>
</html>
