<?php
	/*
		CISERA FEDERICO 5DIT 28/01/2026
		Software per la gestione di un aeroporto
		CodiceVolo#AeroportoPartenza#AeroportoArrivo#Posti#DataPartenza#DurataVolo
	*/
	session_start();
	require_once "Funzioni.php";
	
	//Voli
	$_SESSION["voli"]=$_SESSION["voli"] ?? caricaVoli();
	$voli=$_SESSION["voli"];
	/*echo "<pre>";
	print_r(ordinaVoli($voli));
	echo "</pre>";*/
	ordinaVoli($voli);
	
	//Aeroporti
	$_SESSION["aeroporti"]=$_SESSION["aeroporti"] ?? caricaAeroporti();
	$aeroporti=$_SESSION["aeroporti"];
	sort($aeroporti);
	/*echo "<pre>";
	print_r($aeroporti);
	echo "</pre>";*/
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage</title>
		<style>
			div {
				display: flex;
				flex-wrap: wrap;
				margin-bottom: 20px;
				padding: 5px;
				background-color: #f9f9f9;
				border-radius: 8px;
			}
			label {
				font-family: sans-serif;
				cursor: pointer;
				padding: 5px 10px;
				transition: background 0.3s;
			}
			label:hover {
				background-color: #e0e0e0;
				border-radius: 4px;
			}
			input[type="checkbox"] {
				cursor: pointer;
				vertical-align: middle;
			}
			input[type="submit"] {
				cursor: pointer;
				background-color: red;
				vertical-align: middle;
			}
		</style>
	</head>
	<body>
	<h2>Seleziona gli aeroporti di cui vuoi vedere i voli in partenza</h2>
		<p>
			<form name=cercaVoli action=CercaVoli.php method=post>
				<?php
					//L'utente seleziona gli aeroporti e vengono visualizzati i voli che partono dagli aeroporti selezionati
					/*$i=-1;
					foreach($aeroporti as $chiave => $aeroporto) {
						$i++;
						if($i==0) echo "<div>";
						echo "<input type=checkbox name=aeroportiSelezionati[] id=$aeroporto value=$aeroporto >";
						echo "<label for=$aeroporto>$aeroporto</label>";
						if($i==5) {
							$i=-1;
							echo "</div>";	
						}
					}
					echo "</div>";*/
				?>
				<div>
					<input type=submit name=invia value=INVIA />
				</div>
			</form>
		</p>
		<a href=Logout.php>Ripristina Sessione</a>
	</body>
</html>