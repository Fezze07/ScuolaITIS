<!-- 
Cisera Federico 5DIT 28/10/2025

-->

<!-- Leggo da FILE -->
<?php 
	$f = fopen("menu.txt", "r") or die("Errore nell'apertura nel file");
	$menu = array();
	while($riga=trim(fgets($f))) {
		$rigaEsplosa=explode("#", $riga);
		//Se è valido
		if(count($rigaEsplosa)==2) {
			$menu[trim($rigaEsplosa[0])] = trim($rigaEsplosa[1]);
		}
	}
	fclose($f);
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Scelta</title>
	</head>
	
	<body>
		<h1>Menu</h1>
		<h3>Piatti Disponibili :</h3>
		<!-- 
		<ul>
			<?php
				foreach($menu as $piatto => $prezzo) {
					echo "<li>$piatto - $prezzo €</li>";
				}
			?>
		</ul>
		-->
		
		<p>
			<form name="scelta" action="Pagina2.php" method="post">
				<ul>
					<?php 
						foreach($menu as $piatto => $prezzo) {
							echo"<div>
									<li>
										<input type=\"number\" name=\"$piatto\" id=\"$piatto\" min=\"0\" max=\"100\"> 
										<label for=\"$piatto\">$piatto - $prezzo €</label>
									</li>
								</div>";
						}
					?>
				</ul>
				<input type="submit" name="invia" value="Invia Dati"/>
			</form>
		</p>
		
	</body>
</html>
