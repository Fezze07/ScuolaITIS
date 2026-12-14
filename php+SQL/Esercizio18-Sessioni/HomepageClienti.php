<?php
	/*CISERA FEDERICO 5DIT  - 26/11/2025
	Prova Sessioni - Homepage Clienti*/
	session_start();
	if(!isSet($_SESSION["utente"]["nomeUtente"])) {
		header("location: Login.php?err=2");
		session_destroy();
		die();
	}
?>

<!DOCTYPE html>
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
			$nomeUtente=trim($_SESSION["utente"]["nomeUtente"]) ?? null;
		?>
		<h1>Homepage Clienti</h1>
		<h3><?php echo "Benvenuto $nomeUtente" ?></h3>
		
		<a href="Logout.php">LOGOUT</a>
	</body>
</html>