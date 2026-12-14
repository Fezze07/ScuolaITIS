<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 8 - Storico 
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Storico</title>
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
		?>
		
		<h1>Biblioteca - Storico</h1>
        <?php
			$f=apriFile("$email.lib", "r");
			$storico=prendiLibriPrestito($f);
			if(count($storico)==0) {
				echo "<p>Non hai prenotato alcun libro</p>";
				echo "<div>
					<p>Vuoi prendere in prestito un libro? ->
					<a href=\"Pagina6-Prestito.php?email=<?php echo $email; ?>\">Prestito Libri</a>
					</p></div>";
			} else {
				echo "<h3>Tutte le tue operazioni :</h3>";
				echo "<ul>";
				foreach($storico as $indice => $libro) {
					echo "<li>$libro</li>";
				}
				echo "</ul>";
			}
		?>
		<a href="Pagina5-HomepageClienti.php?email=<?php echo $email; ?>">Homepage</a>
	</body>
</html>