<!-- 
Cisera Federico 5DIT 29/10/2025

Pagina 5 - Apribile solo da Admin per aggiungere Piatti
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    }
	
	if(isSet($_REQUEST["err"])) {
		$err=$_REQUEST["err"];
		switch($err) {
			case 1:
				echo "<p>CODICE 1 = Piatto già inserito</p>";
				break;
		}
	}

    //Apertura File Menu
    $f=fopen("menu.txt", "r") or die("Errore nell'apertura del file menu.txt");
    $menu=array();
    while($riga=trim(fgets($f))) {
        $rigaEsplosa=explode("#", $riga);
        if(count($rigaEsplosa)==2) {
            $menu[trim($rigaEsplosa[0])]=trim($rigaEsplosa[1]);
        }
    }
    fclose($f);

    $nomeUtente=$_REQUEST["nomeUtente"];
    echo "Benvenuto amministratore $nomeUtente";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Schermata Admin</title>
    </head>
    <body>
        <h1>Lista al momento</h1>
        <p>
            <ul>
                <?php
                    //Lista Piatti
                    foreach($menu as $piatto => $prezzo) {
                        echo "<li>";
                        echo "$piatto al prezzo di $prezzo";
                        echo "</li>";
                    }
                ?>
            </ul>
        </p>

        <h2>Aggiungi il nome e la quantita qua sotto :</h2>
        <p>
            <form name="aggiungiPiatto" action="Pagina6.php" method="post">
                <div>
                    <label for="piatto">Piatto da inserire</label>
                    <input type="text" name="piatto" id="piatto" placeholder="Piatto" required/>
                    <input type="number" name="prezzo" min="0" max="1000" placeholder="Prezzo" required/>
                </div>

                <input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
                <input type="submit" name="invia" value="CONFERMA"/>
            </form>
        </p>
    </body>
</html>