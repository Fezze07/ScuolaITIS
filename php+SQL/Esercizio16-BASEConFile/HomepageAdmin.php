<!-- 
Cisera Federico 5DIT 19/11/2025
Pagina Homepage Admin
-->

<DOCTYPE html>
<html>
	<head>
		<title>Homepage Admin</title>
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
		<h1>Homepage Admin</h1>
		
	</body>
</html>