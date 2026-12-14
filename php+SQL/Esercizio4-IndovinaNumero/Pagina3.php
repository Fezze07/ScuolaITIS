<!-- Cisera Federico 5DIT - 06/10/2025
Gioco dell'Indovina Numero (l'utente sceglie un numero, il programma gli dice se è maggiore, minore o uguale)
Il programma sceglie numero da 0 a 100. 
Pagina 3 - Benvenuto + Tentativo n. + Numero Minore/Maggiore-->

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
				if(isSet($_REQUEST["err"])) {
					$err=$_REQUEST["err"];
					switch($err) {
						//Numero Maggiore
						case 3:
							echo "<h2>Il numero indovinato è troppo grande!</h2>";
							break;
						case 4:
							echo "<h2>Il numero indovinato è troppo piccolo!</h2>";
							break;
						default:
							echo "<h2>Errore Inatteso!</h2>";
					}
				}
				$nomeUtente=$_REQUEST["nomeUtente"];
				echo "<p>Benvenuto $nomeUtente</p>";
				$numGenerato=$_REQUEST["numGenerato"]+0;
				
				//Numero Tentativi
				if(isSet($_REQUEST["numTentativi"])) {
					$numTentativi=$_REQUEST["numTentativi"]+0;
					echo "<p>Numero Tentativi : $numTentativi</p>";
				} else {
					$numTentativi = 1;
					echo "<p>Numero Tentativi : $numTentativi</p>";
				}
			}
		?>
		
		<form name="IndovinaNum" action="Pagina4.php" method="get">
			<label for="numIndovinato">Indovina il numero:</label>
			<input type="number" name="numIndovinato" id="numIndovinato" min="0" max="100" step="1" checked/>
			
			<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
			<input type="hidden" name="numGenerato" value="<?php echo $numGenerato; ?>"/>
			<input type="hidden" name="numTentativi" value="<?php echo $numTentativi; ?>"/>
			
			<input type="submit" name="invia" value="Invia"/>
		</form>
	</body>
</html>
