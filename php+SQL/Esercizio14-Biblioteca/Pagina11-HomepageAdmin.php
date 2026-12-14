<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 11 - HomePage Amministratori
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Amministratori</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>
		<?php
			if(!isSet($_REQUEST["email"])) {
				header("location: Pagina1-Login.php?err=2");
                die();
			} 
			$email=$_REQUEST["email"];
			require "Funzioni.php";
		?>
		
		<h1>Biblioteca - HomePage Amministratori</h1>
		<h2>Funzionalità :</h2>
		<div>
			<p>
				Aggiungi Amministratore ->
				<a href="Pagina12-AggiungiAdmin.php?email=<?php echo $email; ?>">Aggiungi Amministratore</a>
			</p>
		</div>
		<div>
			<p>
				Vuoi forzare la restituizione di un libro? ->
				<a href="Pagina14-ForzaRestituzione.php?email=<?php echo $email; ?>">Forza Restituzione</a>
			</p>
		</div>
		<div>
			<p>	
				Vuoi risalire al proprietario di un libro? ->
				<a href="Pagina16-Proprietario.php?email=<?php echo $email; ?>">Proprietario</a>
			</p>
		</div>
		<div>
			<p>	
				Vuoi aggiungere un libro? ->
				<a href="Pagina18-AggiungiLibro.php?email=<?php echo $email; ?>">Aggiungi un Libro</a>
			</p>
		</div>
	</body>
</html>