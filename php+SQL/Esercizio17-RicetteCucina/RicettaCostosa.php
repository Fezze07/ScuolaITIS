<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->
<!DOCTYPE html>
<html>
	<head>
		<title>Ricetta più Costosa</title>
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
		<h1>Ricetta più Costosa</h1>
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
		<h2>La ricetta più costosa:</h2>
		<?php
			$ricettaCostosa=trovaRicettaCostosa($listaRicette);
			//Nome#Costo
			$max=0;
			foreach($ricettaCostosa as $nome => $costo) {
				if($costo>$max) {
					$max=$costo;
					$nomeRicettaCostosa=$nome;
				}
			}
			$nomeRicettaCostosa=sostituisciCarattere($nomeRicettaCostosa, "_", " ");
			echo "<p>La ricetta più costosa è : $nomeRicettaCostosa, con un costo di = $max €</p>";
		?>
        <a href="HomepageClienti.php?nomeUtente=$nomeUtente">Homepage</a>
	</body>
</html>