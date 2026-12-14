<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Storico Transazioni
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Storico</title>
	</head>
	<body>
		<?php
			if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Login.php?err=2");
                die();
            }
            $nomeUtente=$_REQUEST["nomeUtente"];
			$saldo=trim($_REQUEST["saldo"])+0;
			require "Funzioni.php";

			//Crea il File, se non esiste
			$f=apriFile("Transazioni$nomeUtente.txt", "a");
			fclose($f);
			$f=apriFile("Transazioni$nomeUtente.txt", "r");
		?>
		
		<h1>Pannello di <?php echo $nomeUtente;?> </h1>
		<h2><?php echo "Il tuo saldo corrente é : $saldo €";?> </h2>
		<ul>
		<?php
			//Stampa transazioni
			$storico=stampaTransazioni($f);
			if(count($storico)==0) {
				header("location: HomepageClienti.php?nomeUtente=$nomeUtente&err=1");
				die();
			} 
			foreach($storico as $indice => $testo) {
				echo "<li>$testo</li>";
			}
		?>
		</ul>
	</body>
</html>