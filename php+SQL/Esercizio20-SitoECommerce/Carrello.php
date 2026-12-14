<?php 
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_SESSION["nomeUtente"])) {
		distruggiSessione("Login.php", 2);
	}
	$lista=$_SESSION["lista"] ?? array();
	$articoli=$_REQUEST["articoli"] ?? array();
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Carrello</title>
	</head>
	<body>
		<h1>Carrello</h1>
		<h2>Gli elementi selezionati: </h2>
		<ul>
			<?php
				//Controllo Errori
				if(count($articoli)==0) {
					header("location: HomepageClienti.php?err=5");
					die();
				}
				//Aggiungi articoli
				foreach($articoli as $chiave => $nome) {
					$quantita=$_REQUEST["quantita$nome"] ?? "";
					if($quantita=="") {
						header("location: HomepageClienti.php?err=6");
						die();
					}
					$prezzo=$quantita*cercaPrezzo($nome);
					$prezzoLista=0;
					if(isSet($lista[$nome])) {
						$prezzoLista=$lista[$nome];
					}
					$lista[$nome]=$prezzoLista+$prezzo;
				}
				//Stampa prodotti
				foreach($lista as $nome => $prezzo) {
					echo "<li>$nome - $prezzo €</li>";
				}
				$_SESSION["lista"]=$lista;
			?>
		</ul>
		<div>
			<a href="HomepageClienti.php">AGGIUNGI ALTRI ARTICOLI</a>
		</div>
		<div>
			<a href="Transazione.php">COMPLETA IL PAGAMENTO</a>
		</div>
		<div>
			<a href="Logout.php">LOGOUT</a>
		</div>
	</body>
</html>