<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 9 - Restituisci Libro 
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Restituisci Libro</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>
		<?php
			if(!isSet($_REQUEST["email"])) {
				header("location: Pagina1-Login.php?err=2");
                die();
			} 
			$email=$_REQUEST["email"];
			require "Funzioni.php";

			$f=apriFile("$email.lib", "r");
			$titoli=prendiTitoliLibriPrestito($f);
			fclose($f);
			if(count($titoli)==0) {
				header("location: Pagina5-HomepageClienti.php?err=1&email=$email");
				die();
			} 
			
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1:
						echo "<h1>Devi selezionare almeno un libro da restituire!</h1>";
						break;	
				}
			}
		?>
		
		<h1>Biblioteca - Restituisci Libro</h1>
		<h3>I tuoi libri in prestito ora :</h3> 
		<p>
			<form name="formRestituzione" action="Pagina10-ControlloRestituzione.php" method="post">
				<?php
					foreach($titoli as $indice => $libro) {
						$f=apriFile("Biblioteca.bib", "r");
						
						echo "<div>";
						echo "<input type=\"checkbox\" name=\"restituisci[]\" id=\"restituisci$libro\" value=\"$libro\" />";
						echo "<label for=\"restituisci$libro\">$libro</label>";
						echo "</div>";
					}
				?>
				<input type="hidden" name="email" value="<?php echo $email; ?>"/>
				<input type="submit" name="conferma" value="RESTITUISCI"/>
			</form>
		</p>
	</body>
</html>