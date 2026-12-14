<!-- Cisera Federico 5DIT - 06/10/2025
Gioco dell'Indovina Numero (l'utente sceglie un numero, il programma gli dice se è maggiore, minore o uguale)
Pagina 5 - Complimenti + Num Tentativi  -->

<!DOCTYPE html>
<html>
	<head>
		<title>Scegli il Numero</title>
	</head>
	
	<body>
		<?php
			if(!isSet($_REQUEST["nomeUtente"])) {
				//Accesso Diretto
				header("location: Pagina1.php?err=2");
				die();
			} else {
				$nomeUtente=$_REQUEST["nomeUtente"];
				echo "<p>Complimenti $nomeUtente!!</p>";
				$numTentativi=$_REQUEST["numTentativi"]+0;
				if($numTentativi==1) {
					echo "<h2>Hai indovinato in 1 solo tentativo!</h2>";
				} else {
					echo "<h2>Hai indovinato in $numTentativi tentativi</h2>";
				}
			}
		?>
	</body>
</html>