<!-- 
CISERA FEDERICO 5DIT  - 26/11/2025
Si vuole realizzare un software per salvare delle ricette di cucina.
Si ha a disposizione un file contenente la lista degli ingredienti con associato un prezzo
	ES = Farina#0,5
Ogni ricetta avrà un file associato contenente i vari ingredienti nell'ordine in cui vanno inseriti
	ES = Farina, Burro, Marmellata
Parte amministratore:
    - aggiunge gli ingredienti
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Homepage Amministratori</title>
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
			$listaIngredienti=prendiListaIngredienti();
			
			//SE ENTRO DAL FORM 
			if(isSet($_REQUEST["ingrediente"])) {
				$ingrediente=trim($_REQUEST["ingrediente"]);
				$prezzo=trim($_REQUEST["prezzo"])+0;
				//Controllo
				foreach($listaIngredienti as $nome => $prezzo) {
					if($nome==$ingrediente) {
						header("location: HomepageAmministratori.php?nomeUtente=$nomeUtente&err=8");
						die();
					}
				}
				aggiungiIngrediente($ingrediente, $prezzo);
			}
		?>
		<h1>Homepage Admin</h1>
		<h2>Gli ingredienti sono:</h2>
        <ul>
            <?php
                foreach($listaIngredienti as $nome => $prezzo) {
                    echo "<li>$nome</li>";
                }
            ?>
        </ul>
		<h2>Aggiungi gli ingredienti qua sotto:</h2>
		<p>
			<form name=formAggiungiIngredienti action=HomepageAmministratori.php method=post>
				<div>
					<label for=ingrediente>Ingrediente :</label> 
					<input type=text name=ingrediente id=ingrediente placeholder="Inserisci l'ingrediente" required/>
				</div>
				<div>
					<label for=prezzo>Prezzo (g, ml) :</label> 
					<input type=number name=prezzo id=prezzo min=0 step=0.01 max=10000 placeholder="Prezzo" required/>
				</div>
				<input type=hidden name=nomeUtente value= <?php echo $nomeUtente; ?> />
				<input type=submit name=inserisci value=INSERISCI />
			</form>
		</p>
	</body>
</html>