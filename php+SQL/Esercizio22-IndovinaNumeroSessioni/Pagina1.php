<?php
	/*
	Cisera Federico 5DIT - 14/01/2025
	Pagina che genera un numero se non è già stato generato
	Richiede in input un numero
	Verifica e restituisce il risultato in pagina 3
	*/
	session_start();
	$numGenerato = $_SESSION["numGenerato"] ?? rand(1,100);
	echo "Num generato = $numGenerato";
	$numTentativi = $_SESSION["numTentativi"] ?? 0;
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Indovina numero</title>
		<style>
			h1 {
				color: red;
			}
			h2 {
				color: green;
			}
			h3 {
				color: pink;
			}
			form {
				color: yellow;
			}
		</style>
	</head>
	<body>
		<h1>Indovina Numero</h1>
		<?php
			echo "<h2>Num partita : $numTentativi</h2>";
			if(isSet($_SESSION["maggiore"])) {
				$maggiore=$_SESSION["maggiore"];
				if($maggiore) {
					echo "<h3>Il numero generato è minore! </h3>";
				} else {
					echo "<h3>Il numero generato è maggiore! </h3>";
				}
			}
		?>
		<p>
			<form name=indovinaNumero action=Pagina2.php method=post>
				<div>
					<label for=num>Scrivi il numero da indovinare : </label>
					<input type=number name=numIndovinato id=num min=1 max=100 placeholder="Inserisci il numero" />
				</div>
				<input type=submit name=indovina value=INDOVINA />
			</form>
		</p>
	</body>
</html>

<?php
	$_SESSION["numGenerato"]=$numGenerato;
	$_SESSION["numTentativi"]=$numTentativi;
?>