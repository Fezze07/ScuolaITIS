<!-- 
Cisera Federico 5DIT 29/10/2025

Pagina 3 - Scelta dal Menu (file menu.txt)
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    }
    $nomeUtente=$_REQUEST["nomeUtente"];
    echo "Ciao $nomeUtente";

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
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Scelta Menu</title>
    </head>
    <body>
        <h1>Scegli la quantita che vuoi ordinare</h1>
        <p>
            <form name="formScelta" action="Pagina4.php" method="post">
                <ul>
                    <?php
                        foreach($menu as $piatto => $prezzo) {
                            echo "<li>";
                            echo "<label for=\"$piatto\">$piatto con prezzo = $prezzo : </label>";
                            echo "<input type= \"number\" name=\"$piatto\" id=\"$piatto\" min=\"0\" max=\"100\" step=\"1\" />";
                            echo "</li>";
                        }
                    ?>
                </ul>
				<input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente; ?>"/>
                <div>
                    <input type="submit" name="invia" value="INVIA"/>
                </div>
            </form>
        </p>
    </body>
</html>