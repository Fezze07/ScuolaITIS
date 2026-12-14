<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 6 - Prendi in Prestito Libri
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Prestito Libri</title>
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
						echo "<h1>Devi selezionare almeno un libro per continuare!</h1>";
						break;	
				}
			}
		?>
		
		<h1>Biblioteca - Prestito Libri</h1>
        <h3>Catalogo Libri: </h3>
		<h4>Puoi scegliere anche più libri contemporanemente!</h4>
		<form name="prestitoLibri" action="Pagina7-ControlloPrestito.php" method="post">
			<?php
				//Prendi Catalogo
				$f=apriFile("Biblioteca.bib", "r");
				$catalogo=array();
				$catalogo=prendiCatalogo($f);
				fclose($f);
				foreach($catalogo as $indice => $testo) {
					//Controllo per stampare solo i libri disponibili
					$rigaEsplosa=explode("-", $testo);
					$disponibilita=trim($rigaEsplosa[0]);
					$libro=trim($rigaEsplosa[1]);
					if($disponibilita=="Disponibile") {
						//Creo i campi del Form Dinamicamente
						echo "<div>";
						echo "<input type=\"checkbox\" name=\"prestito[]\" id=\"prestito$indice\" value=\"$indice\" />";
						echo "<label for=\"prestito$indice\">$libro : </label>";
						echo "</div>";
					}
				}   
			?>
			<input type="hidden" name="email" value="<?php echo $email; ?>"/>
			<input type="submit" name="conferma" value="CONFERMA SCELTA"/>
        </form>
	</body>
</html>