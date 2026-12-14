<!DOCTYPE html>
<html>
	<head>
		<title>Stampo Valori</title>
	</head>
	
	<body>
		<pre>
			<?php var_dump($_REQUEST); ?>
		</pre>	
		
		<?php
			//Creo nuova lista se non ho selezionato nulla
			if(isSet($_REQUEST["elemento"])) {
				$lista=$_REQUEST["elemento"];
			} else {
				$lista=array();
			}
			
			//Array as Indice => Valore
			echo "<ul>";
			foreach($lista as $chiave => $valore) {
				echo "<li>$valore</li>";
			}
			echo "</ul>";
		?>
		
	</body>
</html>