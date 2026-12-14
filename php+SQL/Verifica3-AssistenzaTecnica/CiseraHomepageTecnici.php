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
		<title>Homepage Tecnici</title>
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
			
			$listaRichieste=prendiListaRichieste() ?? array();
			$listaCompletati=prendiListaRichiesteCompletate($listaRichieste) ?? array();
		?>
		<h1>Cisera Assistenza - Homepage Tecnici</h1>
		<?php
			if(count($listaRichieste)==0) {
				echo "<h3>Non ci sono richieste da fare</h3>";
			} else {
				echo "<ul>";
				foreach($listaCompletati as $indice => $richiesta) {
					//Id, Descrizione, Stato (0->Da fare, 1->Completato)
					$id=$richiesta["Id"];
					$descrizione=$richiesta["Descrizione"];
					$stato=$richiesta["Stato"];
					if($stato==0) {
						echo "<li>$id - $descrizione</li>";
					}
				}
				echo "</ul>";
			}
		?>
		<h2>Prendi in carico una richiesta qua sotto:</h2>
		<p>
			<form name=formAccettaRichiesta action=CiseraAccettaRichiesta.php method=post >
				<div>
					<label for=richieste>Seleziona una richiesta</label>
					<select name=richieste id=richieste>
						<?php
							foreach($listaCompletati as $indice => $richiesta) {
								//Id, Descrizione, Stato (0->Da fare, 1->Completato)
								$descrizione=$richiesta["Descrizione"];
								$stato=$richiesta["Stato"];
								if($stato==0) {
									echo "<option name=$id> $descrizione </option>";
								}
							}
						?>
					</select>
				</div>
				<input type=submit name=richiedi value=RICHIEDI />
			</form>
		</p>
		<a href=CiseraLogout.php>LOGOUT</a>
	</body>
</html>
