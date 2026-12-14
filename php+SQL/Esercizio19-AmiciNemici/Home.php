<?php
	session_start();
	require_once "Funzioni.php";
	/*
	CISERA FEDERICO 5DIT - 05/12/2025 
	Abbiamo una lista di AMICI e NEMICI
	La pagina deve: 
	 - aggiungere un amico
	 - aggiungere un nemico
	 - litiga (da amico a nemico)
	 - fai pace (da nemico a amico) 
	*/
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Amici e Nemici</title>
		<style>
			.errore {
				color:red
			}
		</style>
	</head>
	<body>
		<?php
			echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
			$lista=$_SESSION["lista"] ?? array();
			$amici=$lista["amici"] ?? array();
			$nemici=$lista["nemici"] ?? array();
			
			if(count($amici)!=0) {
				echo "<h2>Gli amici sono: </h2>";
				echo "<ul>";
				foreach($amici as $chiave => $nome) {
					echo "<li>$nome</li>";
				}
				echo "</ul>";
			}
			if(count($nemici)!=0) {
				echo "<h2>I nemici sono: </h2>";
				echo "<ul>";
				foreach($nemici as $chiave => $nome) {
					echo "<li>$nome</li>";
				}
				echo "</ul>";
			}
		?>
		<p>
			<form name=aggiungiAmico action=Modifica.php method=post>
				<div>
					<label for=nomeAmico>Nome Amico : </label>
					<input type=text name=nome id=nomeAmico placeholder="Inserisci il nome dell'amico" required />
				</div>
				<input type=submit name=submitAmico value="AGGIUNGI AMICO"/>
			</form>
		</p>
		<p>
			<form name=aggiungiNemico action=Modifica.php method=post>
				<div>
					<label for=nomeNemico>Nome Nemico : </label>
					<input type=text name=nome id=nomeNemico placeholder="Inserisci il nome del nemico" required />
				</div>
				<input type=submit name=submitNemico value="AGGIUNGI NEMICO"/>
			</form>
		</p>
		<p>
			<form name=formLitiga action=Modifica.php method=post>
				<div>
					<label for=litiga>Litiga : </label>
					<select name=litiga id=litiga>
						<?php 
							foreach($amici as $chiave => $nome) {
								echo "<option value=\"$nome\">$nome</option>";
							}
						?>
					</select>
				</div>
				<input type=submit name=submitLitiga value="LITIGA"/>
			</form>
		</p>
		<p>
			<form name=formPace action=Modifica.php method=post>
				<div>
					<label for=pace>Fai Pace : </label>
					<select name=pace id=pace>
						<?php 
							foreach($nemici as $chiave => $nome) {
								echo "<option value=\"$nome\">$nome</option>";
							}
						?>
					</select>
				</div>
				<input type=submit name=submitPace value="FAI PACE"/>
			</form>
		</p>
		<a href="Logout.php">Logout</a>
	</body>
</html>