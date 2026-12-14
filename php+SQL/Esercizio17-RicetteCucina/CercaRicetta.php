<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->
<!DOCTYPE html>
<html>
	<head>
		<title>Cerca Ricetta</title>
        <style>
			.errore {
				color: red;
			}
		</style>
	</head>
	<body>
		<?php 
            if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Login.php?err=2");
                die();
            }
            require_once "Funzioni.php";
            echo (isSet($_REQUEST["err"]) ? stampaErrore($_REQUEST["err"]) : "");
            $nomeUtente=trim($_REQUEST["nomeUtente"]);
            
            //SE ENTRO DAL FORM
            if(isSet($_REQUEST["cercaRicetta"])) {
                $ricetta=trim($_REQUEST["ricetta"]);
				$ricetta=sostituisciCarattere($ricetta, " ", "_");
                if(!verificaRicetta($ricetta)) {
                    header("location: CercaRicetta.php?nomeUtente=$nomeUtente&err=5");
                    die();
                }
                $ingredientiRicetta = prendiIngredientiRicetta($ricetta);
				$ricetta=sostituisciCarattere($ricetta, "_", " ");
                echo "<h2>La ricetta per $ricetta :</h2>";
                echo "<ul>";
                foreach($ingredientiRicetta as $nome => $quantita) {
                    echo "<li>$nome - Quantità: $quantita</li>";
                }
                echo "</ul>";
            }
		?>
		<h1>Cerca Ricetta</h1>
        <h2>Le ricette sono:</h2>
        <ul>
            <?php
                $listaRicette=prendiListaRicette();
                foreach($listaRicette as $chiave => $nome) {
					$nome=sostituisciCarattere($nome, "_", " ");
                    echo "<li>$nome</li>";
                }
            ?>
        </ul>
        <p>
            <form name=cercaRicetta action=CercaRicetta.php method=post>
                <div>
					<label for=ricetta>Inserisci la ricetta : </label>
					<input type=text name=ricetta id=ricetta placeholder="Ricetta" required/>
				</div>
                <input type=hidden name=nomeUtente value= <?php echo $nomeUtente; ?> />
				<input type=submit name=cercaRicetta value=CERCA />
            </form>
        </p>
        <a href="HomepageClienti.php?nomeUtente=$nomeUtente">Homepage</a>
	</body>
</html>