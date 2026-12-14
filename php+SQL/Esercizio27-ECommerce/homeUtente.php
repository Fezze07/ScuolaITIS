<?php
	session_start();
	if(!isSet($_SESSION['user']['Nome'])){
		header("location:login.php?err=6");
		session_destroy();
		die();
	}
	require_once "funzioni.php";
	if(isSet($_REQUEST["err"])) {
		echo controlloErrori($_REQUEST["err"]);
	}
	
	//Prendo i dati dell'utente
	$codUtente=$_SESSION['user']['CodUtente'];
	$nomeUtente=$_SESSION['user']['Nome'];
	
	//Prendo i dati relativi agli ordini
	$articoli=getArticoli();
	$ordini=getOrdini($codUtente);
?>
<!DOCTYPE html>
<html>
	<head>
		<title> HomeUtente </title>
		<style>
			.err {
				color:red;
			}
			.success {
				color:green;
			}
		</style>
	</head>
	<body>
		<h1>Benvenuto <?php echo $nomeUtente;?></h1>
		
		<h2>Cambia Password qui:</h2>
		<form name=formCambiaPassword action=cambioPassword.php method=post >
			<div>
				<label for="vecchia">Vecchia password:</label>
				<input type="password" name="vecchia" id="vecchia" required />
			</div>
			<div>
				<label for="nuova1">Nuova password:</label>
				<input type="password" name="nuova1" id="nuova1" required />
			</div>
			<div>
				<label for="nuova2">Conferma nuova password:</label>
				<input type="password" name="nuova2" id="nuova2" required />
			</div>
			<input type="submit" name="cambia" value="Cambia Password" />
		</form>
		
		<h2>Ordina qui:</h2>
		<form name=formAcquisti action=ordina.php method=post >
			<ul>
				<?php
					foreach($articoli as $articolo) {
						$id = $articolo["CodArticolo"];
						$nome = $articolo["Nome"];
						$prezzo = $articolo["Prezzo"];
						echo "	<li> 	
									<input type=number min=0 name=$id id=$id> 
									<label for=$id> $nome - $prezzo </label>
								</li> ";
					}	
				?>
			</ul>
			<input type="submit" name="acquista" value="Acquista" />
		</form>
		
		<?php
			//Dati degli ordini 
			if(count($ordini)!=0) echo "<h2>I tuoi ordini sono:</h2>";
			foreach($ordini as $ordine) {
				/*/echo "<pre>";
				print_r($ordine);
				echo "</pre>";*/
				
				//Prendo i dati relativi all'ordine
				$id = $ordine[0]["CodOrdine"];
				$data = $ordine[0]["Data"];
				
				echo "<ul>";
					echo "<li> Ordine $id - $data</li>";
					echo "<ul>";
						foreach ($ordine as $info) {
							$prezzo = $info["Prezzo"];
							$quantita = $info["Quantita"];
							$nomeArticolo = $info["Nome"];
							$descrizioneArticolo = $info["Descrizione"];
							echo "<li>";
							echo "$quantita x $nome al prezzo di $prezzo €";
							echo "<br> - - $descrizioneArticolo";
							echo "</li>";
						}
					echo "</ul>";
				echo "</ul>";
			}
		?>

		<a href="logout.php">Logout</a>
	</body>
</html>