<?php
	session_start();
	require_once "Funzioni.php";
	$aeroportiSelezionati=$_REQUEST["aeroportiSelezionati"] ?? array();
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Cerca Voli</title>
	</head>
	<body>
	<?php 
		if(count($aeroportiSelezionati)==0) {
			echo "<h2>Non hai selezionato nulla!!</h2>";
		} else {
			echo "<h2>Gli aeroporti selezionati : </h2>";
			echo "<ul>";
			foreach($aeroportiSelezionati as $indice => $aeroporto) {
				echo "<li>$aeroporto</li>";
				$partenze=getPartenzeFromAeroporto($aeroporto);
				if(count($partenze)==0){
					echo "<p>Questo aeroporto non ha partenze!<p>";
				} else {
					foreach($partenze as $indice => $partenza) {
						echo "<p>Vola in destinazione = $partenza<p>";
					}
				}
			}
			echo "</ul>";
		}
	?>
	</body>
</html>