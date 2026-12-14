<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Homepage Clienti
-->

<DOCTYPE html>
<html>
	<head>
		<title>Homepage Clienti</title>
		<style>
			.errore {
				color: red;
			}
		</style>
	</head>
	<body>
		<?php
			require_once "Funzioni.php";
			echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
			$nomeUtente=trim($_REQUEST["nomeUtente"]) ?? null;
		?>
		<h1>Homepage Clienti</h1>
		
	</body>
</html>