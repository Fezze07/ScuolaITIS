<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 18 - Aggiungi Dati Nuovo Libro
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Pagina Aggiungi Libro</title>
		<link rel="stylesheet" type="text/css" href="stili.css">
	</head>
	<body>	
        <?php
			if(!isSet($_REQUEST["email"])) {
				header("location: Pagina1-Login.php?err=2");
                die();
			} 
			$email=$_REQUEST["email"];

			if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>Codice ISBN gia inserito!</h1>";
                        break;    
                }
            }
		?>
        
		<h1>Biblioteca - Aggiungi Libro</h1>
		<p>
			<form name="formDatiLibro" action="Pagina19-ControlloAggiungiLibro.php" method="post">
                <!-- ISBN,Titolo,Autore,Anno,Disponibile -->
                <div>
					<label for="ISBN">ISBN: </label>
					<input type="text" name="ISBN" id="ISBN" placeholder="Inserisci il ISBN" required/>
				</div>
                <div>
					<label for="titolo">Titolo: </label>
					<input type="text" name="titolo" id="titolo" placeholder="Inserisci il titolo" required/>
				</div>		
                <div>
					<label for="autore">Autore: </label>
					<input type="text" name="autore" id="autore" placeholder="Inserisci l'autore" required/>
				</div>	
				<div>
					<label for="anno">Anno: </label>
					<input type="text" name="anno" id="anno" placeholder="Inserisci l'anno" required/>
				</div>
                <input type="hidden" name="email" value="<?php echo $email; ?>"/>
				<input type="submit" name="aggiungi" value="AGGIUNGI" />
			</form>
		</p>
	</body>
</html>