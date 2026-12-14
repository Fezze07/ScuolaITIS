<pre>
	<?php
		//se entro direttamente a Pagina3 mi manda a Pagina1
		if(!isSet($_REQUEST["nomeUtente"])) {
			header("location: Pagina1.php?err=2");
			die();
		}
	?>
</pre>

<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Benvenuto (3)</title>
	</head>
	<body>
		<p> 
			<?php
				$nomeUtente = $_REQUEST["nomeUtente"];
				echo "Benvenuto $nomeUtente";
			?>
		</p>
	</body>
</html>