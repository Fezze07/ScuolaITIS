<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Homepage Admin
Gli amministratori possono:
 - visualizzare la lista degli utenti ordinata per saldo crescente/decrescente
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Admin</title>
	</head>
	<body>
		<?php
			if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Login.php?err=2");
                die();
            }
            $nomeUtente=$_REQUEST["nomeUtente"];
			require "Funzioni.php";
		?>
		
		<h1>Pannello Admin di <?php echo $nomeUtente; ?> </h1>
		<!-- Funzionalità -->
		<p>
			<form name="formAdmin" action="HomepageAdmin.php" method="post">
				<h4>Vuoi visualizzare per quale ordine?</h4>
				<div>
					<input type="radio" name="ordine[]" id="crescente" value="1"/>
					<label for="crescente">Ordine Crescente</label>
				</div>
				<div>
					<input type="radio" name="ordine[]" id="decrescente" value="2" checked/>
					<label for="decrescente">Ordine Decrescente</label>
				</div>
				<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
				<input type="submit" name="invia" value="INVIA">
			</form>
		</p>
		<?php
			if(isSet($_REQUEST["ordine"])) {
				$ordineArray=$_REQUEST["ordine"];
				$ordine=$ordineArray[0];
				//Scrivi Lista
				$lista=array();
				$lista=stampaLista($ordine);
				if($ordine==1) {
					//Crescente
					$ordine="crescente";
				} else {
					//Decrescente
					$ordine="decrescente";
				}

				echo "<h3>La lista ordinata in ordine $ordine è :</h3>";
				echo "<ul>";
				foreach($lista as $nomeUtente => $saldo) {
					echo "<li>$nomeUtente - $saldo € </li>";
				}
				echo "</ul>";
			}
		?>
	</body>
</html>