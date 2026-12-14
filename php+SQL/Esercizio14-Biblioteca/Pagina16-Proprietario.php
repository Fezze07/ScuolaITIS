<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 16 - Risalire al proprietario del Libro
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Controlla proprietario libro</title>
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

            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>Codice ISBN non trovato!</h1>";
                        break;
                    case 2:
                        echo "<h1>Libro presente in biblioteca!</h1>";
                        break;    
                }
            }
		?>
		
		<h1>Biblioteca - Controlla Proprietari</h1>
        <h2>Il catalogo ora: </h2>
        <ul>
            <?php
                $f=apriFile("Biblioteca.bib", "r");
                $catalogo=prendiCatalogo($f);
                foreach($catalogo as $indice => $testo) {
                    echo "<li>$testo</li>";
                }
            ?>
        </ul>

        <h3>Inserisci l'ISBN del libro da controllare</h3>
		<p>
			<form name="formProprietario" action="Pagina17-ControlloProprietario.php" method="post">
                <!-- ISBN,Titolo,Autore,Anno,Disponibile -->
                <div>
					<label for="ISBN">ISBN: </label>
					<input type="text" name="ISBN" id="ISBN" placeholder="Inserisci il ISBN" required/>
				</div>
                <input type="hidden" name="email" value="<?php echo $email; ?>"/>
				<input type="submit" name="controlla" value="CONTROLLA" />
			</form>
		</p>
        <a href="Pagina11.php?email=<?php echo $email; ?>">Homepage</a>        
        <?php
            if(isSet($_REQUEST["proprietario"])) {
                $proprietario=$_REQUEST["proprietario"];
                echo "<h3>Il proprietario del libro è: $proprietario</h3>";
            }
        ?>
	</body>
</html>