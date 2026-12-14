<?php
	/*
	CISERA FEDERICO 5DIT - 20/01/2026
	Ogni personal trainer può visualizzare la lista dei clienti che segue
	*/
	session_start();
	require_once "Funzioni.php";
	echo isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "";
	if(!isSet($_SESSION["email"])) {
		header("location: Login.php?err=2");
		die();
	}
	//Prendi parametri
	$email=$_SESSION["email"];
	$listaClienti=trovaListaClienti($email);
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Personal Trainer</title>
		<style>
			.err {
				color:red;
			}
		</style>
	</head>
	<body>
		<h1>Palestra Cisera - Homepage Personal Trainer</h1>
		<?php
			//Stampo
			if(count($listaClienti)!=0) {
				echo "<h2>I clienti che segui sono: </h2>";
				echo "<ul>";
				foreach($listaClienti as $indice => $email) {
					$dati=trovaNomeCognomeDaMail($email);
					$testo="$dati[1] $dati[0]";
					echo "<li>$testo</li>";
				}
				echo "</ul>";
			} else {
				echo "<h2>Non stai seguendo nessun cliente! </h2>";
			}
		?>
		<a href=Logout.php>Logout</a>
	</body>
</html>