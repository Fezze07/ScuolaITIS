<!-- 
CISERA FEDERICO 5DIT - 15/10/2025

Pagina 4 -> Visualizza Elementi Acquistati + Calcolo Totale + Sconto 20% se maggiore di 100
-->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Pagina1.php?err=2");
		die();
	} else {
		//prendi parametri
		$nomeUtente=$_REQUEST["nomeUtente"];
		//articolo1
		$nomeArt1=trim($_REQUEST["nomeArt1"]);
		$prezzoArt1=$_REQUEST["prezzoArt1"];
		$quantitaArt1=$_REQUEST["quantitaArt1"];
		//articolo2
		$nomeArt2=trim($_REQUEST["nomeArt2"]);
		$prezzoArt2=$_REQUEST["prezzoArt2"];
		$quantitaArt2=$_REQUEST["quantitaArt2"];
		//articolo3
		$nomeArt3=trim($_REQUEST["nomeArt3"]);
		$prezzoArt3=$_REQUEST["prezzoArt3"];
		$quantitaArt3=$_REQUEST["quantitaArt3"];
		//articolo4
		$nomeArt4=trim($_REQUEST["nomeArt4"]);
		$prezzoArt4=$_REQUEST["prezzoArt4"];
		$quantitaArt4=$_REQUEST["quantitaArt4"];
		//articolo5
		$nomeArt5=trim($_REQUEST["nomeArt5"]);
		$prezzoArt5=$_REQUEST["prezzoArt5"];
		$quantitaArt5=$_REQUEST["quantitaArt5"];
		
		echo "<h3>$nomeUtente, il tuo carrello (solo articoli validi) ora é : </h3>";
		
		//controllo errori
		$flag=true;
		
		//articolo1
		if($quantitaArt1>0) {
			if($prezzoArt1>0) {
				if($nomeArt1!="") {
					echo "<p>$quantitaArt1 $nomeArt1 al prezzo di $prezzoArt1 ciascuno</p>";
					$costo1=$prezzoArt1*$quantitaArt1;
				} else {
					$flag=false;
				}					
			} else {
				$flag=false;
			}
		} else {
			if($prezzoArt1>0 || $nomeArt1!="") {
				$flag=false;
			}
		} 
		
		//articolo2
		if($quantitaArt2>0) {
			if($prezzoArt2>0) {
				if($nomeArt2!="") {
					echo "<p>$quantitaArt2 $nomeArt2 al prezzo di $prezzoArt2 ciascuno</p>";
					$costo2=$prezzoArt2*$quantitaArt2;
				} else {
					$flag=false;
				}					
			} else {
				$flag=false;
			}
		} else {
			if($prezzoArt2>0 || $nomeArt2!="") {
				$flag=false;
			}
		}
		
		//articolo3
		if($quantitaArt3>0) {
			if($prezzoArt3>0) {
				if($nomeArt3!="") {
					echo "<p>$quantitaArt3 $nomeArt3 al prezzo di $prezzoArt3 ciascuno</p>";
					$costo3=$prezzoArt3*$quantitaArt3;
				} else {
					$flag=false;
				}					
			} else {
				$flag=false;
			}
		} else {
			if($prezzoArt3>0 || $nomeArt3!="") {
				$flag=false;
			}
		}
		
		//articolo4
		if($quantitaArt4>0) {
			if($prezzoArt4>0) {
				if($nomeArt4!="") {
					echo "<p>$quantitaArt4 $nomeArt4 al prezzo di $prezzoArt4 ciascuno</p>";
					$costo4=$prezzoArt4*$quantitaArt4;
				} else {
					$flag=false;
				}					
			} else {
				$flag=false;
			}
		} else {
			if($prezzoArt4>0 || $nomeArt4!="") {
				$flag=false;
			}
		}
		
		//articolo5
		if($quantitaArt5>0) {
			if($prezzoArt5>0) {
				if($nomeArt5!="") {
					echo "<p>$quantitaArt5 $nomeArt5 al prezzo di $prezzoArt5 ciascuno</p>";
					$costo5=$prezzoArt5*$quantitaArt5;
				} else {
					$flag=false;
				}					
			} else {
				$flag=false;
			}
		} else {
			if($prezzoArt5>0 || $nomeArt5!="") {
				$flag=false;
			}
		}
		
		if(!$flag) {
			header("location: Pagina3.php?nomeUtente=$nomeUtente&err=3");
		}
		
		//costo
		$costoTotale=$costo1+$costo2+$costo3+$costo4+$costo5;
		if($costoTotale>0) {
			if($costoTotale>100) {
				$sconto=($costoTotale*20)/100;
				$costoTotale=$costoTotale-$sconto;
				echo "<h2>Il costo totale è : $costoTotale €, grazie allo sconto del 20%</h2>";
			} else {
				echo "<h2>Il costo totale è : $costoTotale €</h2>";
			}
		}
		
	}
	
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Carrello</title>
	</head>
	
	<body>
		<p>
			<form name="ritornaLogin" action="Pagina1.php" method="post">
				<input type="submit" name="invia" value="Login"/>
				<label for="invia"> Ritorna al Login </label>
			</form>
		</p>
		
		<p>
			<form name="ritornaCarrello" action="Pagina3.php" method="post">
				<input type="hidden" name="nomeUtente" value=" <?php echo $nomeUtente; ?>"/>
				<input type="submit" name="invia" value="Carrello"/>
				<label for="invia"> Ritorna al Carrello </label>
			</form>
		</p>
	</body>
</html>