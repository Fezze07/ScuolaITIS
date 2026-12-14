<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->
<!DOCTYPE html>
<html>
	<head>
		<title>Aggiungi Ricetta</title>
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
		?>
		<h1>Aggiungi Ricetta</h1>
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
		<h2>Aggiungi una ricetta qua sotto:</h2>
        <p>
            <form name=aggiungiRicetta action=AggiungiRicettaControllo.php method=post>
                <div>
                    <label for=ricetta>Nome Ricetta : </label>
                    <input type=text name=ricetta id=ricetta placeholder="Inserisci nome della ricetta" required />
                </div>
                <?php 
					$listaIngredienti=prendiListaIngredienti();
					foreach($listaIngredienti as $nome => $prezzo) {
						echo "<div>";
						echo "<input type=number name=ingredienti[] id=$nome min=0 max=5000  step=0.01 placeholder=\"Quantita\" />";
						echo "<label for=$nome> $nome - Costo : $prezzo € </label>";
						echo "</div>";
					}
				?>
                <input type=hidden name=nomeUtente value=<?php echo $nomeUtente; ?> />
				<input type=submit name=aggiungiRicetta value=AGGIUNGI />
            </form>
        </p>
        <a href="HomepageClienti.php?nomeUtente=$nomeUtente">Homepage</a>
	</body>
</html>