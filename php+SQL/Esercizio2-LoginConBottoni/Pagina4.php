<!--Cisera Federico 5DIT - 02/10/2025
Pagina Win/Lose -->

<!DOCTYPE html>
<html>
    <head>
        <title> Pagina di Gioco </title>
    </head>
    <body>
        <p>
            <?php
				if(!isSet($_REQUEST["invia"])) {
					header("location: Pagina1.php?err=2");
					die();
				}
				$sceltaGiocatore=$_REQUEST["gioco"];
				echo "<p>Hai scelto: $sceltaGiocatore</p>";
                
				$sceltaCPUnumero=rand(0,2);
				switch($sceltaCPUnumero) {
					case 0:
						$sceltaCPU="sasso";
						break;
					case 1:
						$sceltaCPU="carta";
						break;
					case 2:
						$sceltaCPU="forbice";
						break;
					default:
						header("location: Pagina1.php?err=3");
						die();
				}
				echo "<p>La CPU ha scelto: $sceltaCPU</p>";

				switch($sceltaGiocatore) {
					case "sasso":
						switch($sceltaCPU) {
							case "sasso" : 
								$stato="pareggio";
								break;
							case "forbice" : 
								$stato="vinto";
								break;
							case "carta" : 
								$stato="perso";
								break;
						}
						break;
					case "carta":
						switch($sceltaCPU) {
							case "sasso" : 
								$stato="vinto";
								break;
							case "forbice" : 
								$stato="perso";
								break;
							case "carta" : 
								$stato="pareggio";
								break;
						}
						break;	
					case "forbice":
						switch($sceltaCPU) {
							case "sasso" : 
								$stato="perso";
								break;
							case "forbice" : 
								$stato="pareggio";
								break;
							case "carta" : 
								$stato="vinto";
								break;
						}
						break;	
				}
				
				switch($stato) {
					case "vinto" :
						echo "<h1> Hai vintooooo!! </h1>";
						break;
					case "perso" :
						echo "<h1> Hai perso... </h1>";
						break;
					case "pareggio" :
						echo "<h1> Pareggio! </h1>";
						break;	
					default :
						header("location: Pagina1.php?err=4");
						die();							
				}
            ?>
        </p>
    </body>
</html>