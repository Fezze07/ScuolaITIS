<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 5 - HomePage Clienti
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage</title>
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
						echo "<h1>Devi prima prenotare un libro per poterlo restituire!</h1>";
						break;
				}
			}
		?>
		
		<h1>Biblioteca - HomePage</h1>
        <h3>Catalogo Libri: </h3>
        <ul>
            <?php
                //Stampa Catalogo
                $f=apriFile("Biblioteca.bib", "r");
                $catalogo=array();
                $catalogo=prendiCatalogo($f);
                fclose($f);
                foreach($catalogo as $indice => $testo) {
                    echo "<li>$testo</li>";
                }   
            ?>
        </ul>
		<h3>Libri in prestito ora:</h3>
		<ul>
			<?php
                //Stampa Libri in Prestito
				//A per creare il file se non esiste, R per leggerlo
				$f=apriFile("$email.lib", "a");
				fclose($f);
                $f=apriFile("$email.lib", "r");
                $prestito=array();
				$prestito=prendiTitoliLibriPrestito($f);
				fclose($f);
				if(count($prestito)==0) {
					echo "<li>Non hai libri in prestito</li>";
				} else {
					foreach($prestito as $indice => $testo) {
						echo "<li>$testo</li>";
					}
				}
            ?>
		</ul>
		<h2>Altre funzionalità :</h2>
		<div>
			<p>
				Vuoi prendere in prestito un libro? ->
				<a href="Pagina6-Prestito.php?email=<?php echo $email; ?>">Prestito Libri</a>
			</p>
		</div>
		<div>
			<p>
				Vuoi vedere quanti libri hai preso dal momento dell'iscrizione? ->
				<a href="Pagina8-Storico.php?email=<?php echo $email; ?>">Storico</a>
			</p>
		</div>
		<div>
			<p>	
				Vuoi restituire un libro? ->
				<a href="Pagina9-Restituzione.php?email=<?php echo $email; ?>">Restituisci un Libro</a>
			</p>
		</div>
		
	</body>
</html>