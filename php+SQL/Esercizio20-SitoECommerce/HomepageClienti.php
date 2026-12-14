<?php 
	/*
	CISERA FEDERICO 5DIT - 17/12/2025
	Si vuole gestire un sito di e-commerce
	Ogni utente, una volta effettuato il login all'utente viene presentata una lista di elementi acquistabili.
	L'utente, mediante opportuni campi di input seleziona quali elementi acquistare e li inserisce nel carrello.
	Una volta nel carrello può continuare con gli acquisti oppure concluderli.
	Nel secondo caso gli viene mostrato il totale della spesa.
	I dati sugli articoli sono presenti in un file articoli.negozio le cui righe sono composte da: nomeArticolo#prezzo
	*/
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_SESSION["nomeUtente"])) {
		distruggiSessione("Login.php", 2);
	}
	(isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
	$lista=prendiLista();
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
		<h1>E-commerce Cisera</h1>
		<h2>Gli elementi acquistabili: </h2>
		<ul>
			<?php
				foreach($lista as $nome => $prezzo) {
					echo "<li>$nome - $prezzo €</li>";
				}
			?>
		</ul>
		<p>
			<form name=formArticoli action=Carrello.php method=post>
				<div>
					<label for=articoli>Seleziona gli articoli : </label>
					<?php
						foreach($lista as $nome => $prezzo) {
							echo "<div>";
							echo "<input type=checkbox name=articoli[] id=$nome value=$nome />";
							echo "<input type=number name=quantita$nome id=quantita$nome min=0 max=10 />";
							echo "<label for=$nome> $nome </label>";
							echo "</div>";
						}
					?>
				</div>
				<input type=submit name=seleziona value=SELEZIONA />
			</form>
		</p>
		<a href="Logout.php">LOGOUT</a>
	</body>
</html>