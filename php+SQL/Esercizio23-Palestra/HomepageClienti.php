<?php
	/*
		CISERA FEDERICO 5DIT - 20/01/2026
		Per ogni utente si conosce la data e l'ora di ogni ingresso effettuato.
		Ogni cliente ha a disposizione 20 ingressi, senza reset
		Ogni utente può :
			- selezionare un personal trainer dal quale può venir seguito.
			- entrare in palestra (max 20).
	*/
	session_start();
	require_once "Funzioni.php";
	echo isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "";
	if(!isSet($_SESSION["email"])) {
		header("location: Login.php?err=2");
		die();
	}
	//Prendi Parametri
	$email=$_SESSION["email"];
	//Valori di Default - Accessi, Email Personal trainer
	$dati=trovaDatiCliente($email);
	$accessi=20-$dati[0];
	//Se accessi=0 blocca HomepageClienti
	if($accessi<=0) {
		unset($_SESSION["email"]);
		header("location: Login.php?err=5");
		die();
	}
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
		<h1>Palestra Cisera - Homepage Clienti</h1>
		<h3>Hai a disposizione ancora <?php echo $accessi ?> accessi! </h3>
		<?php
			//Stampa il personal trainer
			$emailPersonalTrainer=$dati[1];
			if($emailPersonalTrainer!=-1) {
				$datiPersonalTrainer=trovaNomeCognomeDaMail($emailPersonalTrainer);
				$testo="$datiPersonalTrainer[1] $datiPersonalTrainer[0]";
				echo "<h3>Il tuo personal trainer è = $testo</h3>";
				decrementaAccessi($email);
			} else {
				echo "<h3>Non hai ancora nessun personal trainer assegnato!</h3>";
				//Prendi Lista Personal trainer
				$listaPersonalTrainer=trovalistaPersonalTrainer();
				echo "<h4>Selezionalo qua sotto:</h4>";
				echo "<div>";
				echo "<form name=formCliente action=HomepageClientiControllo.php method=post>";
					echo "<select name=scegliPersonal>";
					foreach($listaPersonalTrainer as $email => $personal) {
						$nome=$personal[0];
						$cognome=$personal[1];
						$testo="$nome - $cognome";
						echo "<option value=$email>$testo</option>";
					}
					echo "</select>";
					echo "<input type=submit name=invia value=INVIA >";
				echo "</form>";
				echo "</div>";
			}
		?>
		<a href=HomepageClienti.php>Segna Accesso</a><br>
		<a href=Logout.php>Logout</a>
	</body>
</html>