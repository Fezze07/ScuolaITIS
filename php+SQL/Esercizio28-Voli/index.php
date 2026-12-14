<?php
	session_start();
	require_once "Funzioni.php";
	
	//Prendo i dati e li salvo in sessione
	$utenti=getUtenti();
	$voli=getVoli();
	
	//Controllo messaggi utente
	echo isSet($_REQUEST["msg"]) ? stampaMessaggio($_REQUEST["msg"]) : "";
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Voli</title>
		<style>
			.error {
				color:red;
			}
			.success {
				color:green;
			}
			.info {
				color:blue;
			}
			.disponibili {
				color: pink;
			}
			.nonDisponibili {
				color:orange;
			}
		</style>
	</head>
	<body>
	
		<!-- Lista degli utenti -->
		<div>
			<p>Utenti</p>
			<ul>
				<?php
					foreach($utenti as $utente) {
						$email=$utente["Mail"];
						$nome=$utente["Nome"];
						$cognome=$utente["Cognome"];
						$telefono=$utente["Tel"];
						echo "<li>$email --> Nome: $nome Cognome: $cognome [$telefono]</li>";
					}
				?>
			</ul>
		</div>
		
		<!-- Lista dei voli -->
		<div>
			<p>Voli</p>
			<ul>
				<?php
					$arrayPostiNonDisponibili = array();
					$arrayPostiDisponibili = array();
					
					foreach($voli as $volo) {
						$codVolo=$volo["CodVolo"];
						$durata=$volo["Durata"];
						$data=$volo["Data"];
						
						//Cerco i posti disponibili
						$postiDisponibili=getPostiDisponibiliByCodVolo($codVolo);
						
						//Cerco gli aeroporti
						$aeroporti=getAeroportiByCodVolo($codVolo);
						$cittaP=$aeroporti['Partenza'];
						$cittaA=$aeroporti['Arrivo'];
						
						if($postiDisponibili > 0 ) {
							$testo = "$cittaP - $cittaA --> $postiDisponibili posti disponibili e con durata $durata ore [$data]";
							$arrayPostiDisponibili[] = $testo;
						} else {
							$testo = "$cittaP - $cittaA --> con durata $durata ore [$data]";
							$arrayPostiNonDisponibili[] = $testo;
						}
					}
					
					if(count($arrayPostiDisponibili) != 0) {
						echo "<p class=disponibili> Posti Disponibili </p>";
						foreach($arrayPostiDisponibili as $testo) {
							echo "<li>$testo</li>";
						}
					}
					
					if(count($arrayPostiNonDisponibili) != 0) {
						echo "<p class=nonDisponibili> Posti NON Disponibili </p>";
						foreach($arrayPostiNonDisponibili as $testo) {
							echo "<li>$testo</li>";
						}
					}
				?>
			</ul>
		</div>
		
		<!-- Tabella voli -->
		<h2>La tabella dei voli è: </h2>
		<div>
			<?php
				echo creaTabellaVoli();
			?>
		</div>
		
		<!-- Prenota un volo -->
		<h2>Prenota il tuo volo qua! </h2>
		<p>Inserisci la quantita per ognuno</p>
		<form name=prenotaVolo action=PrenotaVolo.php method=post>
			<?php
				foreach($voli as $volo) {
					$codVolo=$volo["CodVolo"];
					$posti=$volo["Posti"];
					
					//Cerco i posti disponibili
					$postiDisponibili=getPostiDisponibiliByCodVolo($codVolo);
					
					//Cerco gli aeroporti
					$aeroporti=getAeroportiByCodVolo($codVolo);
					$cittaP=$aeroporti['Partenza'];
					$cittaA=$aeroporti['Arrivo'];
					echo "<div>";
						echo "<input type=number id=$codVolo name=$codVolo min=1 max=$postiDisponibili >";
						echo "<label for=$codVolo > $cittaP - $cittaA</label>";
					echo "</div>";
				}
				
				echo "<p> Inserisci la mail dell'utente </p>";
				
				foreach($utenti as $utente) {
					$email=$utente["Mail"];
					echo "<div>";
						echo "<input type=radio id=$email name=email value=$email checked >";
						echo "<label for=$email > $email </label>";
					echo "</div>";
				}
				
				echo "<p> Conferma la prenotazione qua: </p>";
			?>
			
			<input type=submit name=prenota value=PRENOTA />
		</form>
		
		<p class="info" > Effettuta il logout qui: </p>
		<a href='Logout.php'>Logout</a>
	</body>
</html>