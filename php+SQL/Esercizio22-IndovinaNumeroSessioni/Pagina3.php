<?php
	/*
	Cisera Federico 5DIT - 14/01/2025
	Pagina che genera un numero se non è già stato generato
	Richiede in input un numero
	Verifica e restituisce il risultato in pagina 3
	*/
	session_start();
	$numGenerato = $_SESSION["numGenerato"] ?? null;
	$numTentativi = $_SESSION["numTentativi"] ?? 0;
	$riepilogo = $_SESSION["riepilogo"] ?? array();
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Indovina numero - Risultato</title>
		<style>
			h1 {
				color: red;
			}
			h3 {
				color: green;
			}
		</style>
	</head>
	<body>
		<h1>Indovina Numero - Risultato</h1>
		<?php
			if($numTentativi==1) {
				echo "<h3>Hai indovinato il numero $numGenerato in solo $numTentativi tentativo, complimenti!</h3>";
			} else {
				echo "<h3>Hai indovinato il numero $numGenerato in $numTentativi tentativi, complimenti!</h3>";
			}
			//Array di array (numero tentativi, numero indovinato e risultato)
			foreach($riepilogo as $indice => $tentativo) {
				switch($tentativo[2]) {
					case 0:
						$risultato="Indovinato";
						break;
					case 1:
						$risultato="Numero minore";
						break;
					case 2:
						$risultato="Numero maggiore";
						break;		
				}
				echo "<h4>Tentativi $tentativo[0] = Numero Inserito = $tentativo[1] -> $risultato</h4>";
			}
			unset($_SESSION["numGenerato"]);
			unset($_SESSION["numTentativi"]);
			unset($_SESSION["maggiore"]);
			unset($_SESSION["riepilogo"]);
		?>
		<a href="Pagina1.php">Rigioca</a>
	</body>
</html>

