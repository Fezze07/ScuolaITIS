<!-- 
Cisera Federico 5DIT 28/10/2025

-->

<!-- Leggo da FILE -->
<?php 
	$f = fopen("menu.txt", "r") or die("Errore nell'apertura del file menu.txt");
	$menu = array();
	while($riga=trim(fgets($f))) {
		$rigaEsplosa=explode("#", $riga);
		//Se è valido
		if(count($rigaEsplosa)==2) {
			$menu[trim($rigaEsplosa[0])] = trim($rigaEsplosa[1]);
		}
	}
	fclose($f);
	
	function converti($testo) {
		for($i=0; $i<strlen($testo); $i++) {
			if($testo[$i]=='_') {
				$testo[$i]=' ';
			}
		}
		return $testo;
	}
	
	//Scontrino
	$scontrino=fopen("scontrino.txt", "w") or die("Errore nell'apertura del file scontrino.txt");
	
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Carrello</title>
	</head>
	
	<body>
		<h1>Carrello</h1>
		<ul>
			<?php
				$totale=0;
				foreach($_REQUEST as $input => $valore) {
					//Se non è il pulsante invia
					if($input!="invia") {
						//Se non ha valore o è pari a 0 (quindi non è stato ordinato)
						if($valore+0 != 0) {
							//Converto per togliere gli spazi
							$input=converti($input);
							
							//Crea lo scontrino con append (.)
							$testo=$input." $valore x".$menu[$input]." = ".$valore*$menu[$input];
							
							//Calcola Totale
							$totale+=$valore*$menu[$input];
						}
					}
				}
				
			?>
		</ul>
		<p> <?php echo "Il totale è: $totale"; ?> </p>
	</body>
</html>
