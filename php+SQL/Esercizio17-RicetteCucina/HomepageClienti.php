<!-- 
CISERA FEDERICO 5DIT  - 26/11/2025
Si vuole realizzare un software per salvare delle ricette di cucina.
Si ha a disposizione un file contenente la lista degli ingredienti con associato un prezzo
	ES = Farina#0,5
Ogni ricetta avrà un file associato contenente i vari ingredienti nell'ordine in cui vanno inseriti
	ES = Farina, Burro, Marmellata
Il software deve consentire di:
	- cercare una ricetta, e se presente visualizzarla (mostrare tutti gli ingredienti - usare file exist)
	- aggiungere una ricetta (con lista ingredienti variabili, e ingredienti presi dal file lista)
	- visualizzare la ricetta con il costo totale più alto
OPZIONALE 
	- gestire la quantità degli ingredienti (salvare nel file e gestire il costo)
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Clienti</title>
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
		<h1>Homepage Clienti</h1>
        <h2>Gli ingredienti sono:</h2>
        <ul>
            <?php
                $listaIngredienti=prendiListaIngredienti();
                foreach($listaIngredienti as $nome => $prezzo) {
                    echo "<li>$nome</li>";
                }
            ?>
        </ul>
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
		<h2>Le opzioni sono : </h2>
        <div>
            <a href="CercaRicetta.php?nomeUtente=$nomeUtente">Cerca una ricetta</a>
        </div>
        <div>
            <a href="AggiungiRicetta.php?nomeUtente=$nomeUtente">Aggiungi una ricetta</a>
		</div>
        <div>
            <a href="RicettaCostosa.php?nomeUtente=$nomeUtente">Scopri la ricetta più costosa</a>
        </div>
	</body>
</html>