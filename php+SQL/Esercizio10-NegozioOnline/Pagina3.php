<!-- Cisera Federico 5DIT 21/10/2025

Pagina 3 - Scelta con Menu a Tendina con nome e prezzo, con quantita da inserire. Pulsante Ricarica Credito-->

<!DOCTYPE html>
<html>
    <head>
        <title>Carrello</title>
    </head>

    <body>
        <?php
            if(!isSet($_REQUEST["nomeUtente"])) {
                header("location: Pagina1.php?err=2");
                die();
            } else {
                if(isSet($_REQUEST["err"])) {
                    $err=$_REQUEST["err"];
                    switch($err) {
                        case 3:
                            echo "<h1>Codice 3: Seleziona un prodotto! </h1>";
                            break;
                        case 4:
                            echo "<h1>Codice 4: Credito Insufficiente! </h1>";
                            break;    
                        default:
                            echo "<h1>Errore Generico</h1>";
                            break;   
                    }
                } 
                $nomeUtente=$_REQUEST["nomeUtente"];
                $credito=$_REQUEST["credito"];
            }
        ?>

        <h1>Carrello</h1>
        <p>Benvenuto <?php echo $nomeUtente; ?> </p>
        <h3>Credito: <?php echo $credito ?></h3>
        <?php
            if(isSet($_REQUEST["riepilogo"])) {
                $riepilogo=$_REQUEST["riepilogo"];
                echo $riepilogo;
            }
        ?>
    
        <p>
            <!-- Form Carrello -->
            <form name="formCarrello" action="Pagina4.php" method="post">

                <!-- Menu a Tendina con 4 Opzioni-->
                <label for="prodotti">Seleziona il prodotto :</label>
                <select name="prodotti" id="prodotti">
                    <option value="-1"> Scegli </option>
                    <option value="0"> Libro - 15 €</option>
                    <option value="1"> Penna - 2 € </option>
                    <option value="2"> Quaderno - 5 €</option>
                    <option value="3"> Zaino  - 35€</option>
                </select>

                <div>
                    <label for="quantita">Inserisci la quantità</label>
                    <input type="number" name="quantita" id="quantita" placeholder="Quantita" min="1" max="100" step="1" required/>
                </div>

                <input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente;?>"/>
                <input type="hidden" name="credito" value="<?php echo $credito;?>"/>
                <input type="submit" name="carrello" value="Carrello" />
            </form>

            <h3>Ricarica di 100€ con questo pulsante!</h3>
            <!-- Ricarica Credito -->
            <form name="ricarica" action="Pagina5.php" method="post">
                <input type="hidden" name="nomeUtente" value="<?php echo $nomeUtente;?>"/>
                <input type="hidden" name="credito" value="<?php echo $credito;?>"/>
                <input type="submit" name="ricarica" value="RICARICA" />
            </form>
        </p>
    </body>
</html>
