<?php
    /*CISERA FEDERICO 5DIT 08/01/2026
    I videogiochi digitali includono informazioni su:
        - dimensione del download in gigabyte
        - piattaforma digitale di distribuzione (Steam, Epic Games, PlayStation Store)
        - per questi prodotti lo sconto si applica solo se la quantità supera le dieci unità ed è del cinque percento
    Gli accessori sono caratterizzati dal:
        - tipo (controller, cuffie, tastiera)
        - dalla compatibilità con le diverse console
        - non prevedono sconti automatici.
    */
    session_start();
    require_once "../Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: ../Login.php?err=2");
        die();
    }
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Aggiungi Prodotto</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Aggiungi Prodotto</h1>
        <p>
            <?php 
            //Se il tipo è già stato scelto faccio vedere la schermata per i dati del prodotto
            if(isSet($_REQUEST["tipo"])) {
                $tipo=$_REQUEST["tipo"];
                $_SESSION["tipo"]=$tipo;
                echo "<h3>Inserisci i parametri per ognuno</h3>";
                echo "<form name=formVideogiochiFisici action=AggiungiProdottoControllo.php method=post>
                        <div>
                            <label for=nome>Nome = </label>
                            <input type=text name=nome id=nome placeholder='Nome del prodotto' required>
                        </div>
                        <div>
                            <label for=codice>Codice = </label>
                            <input type=text name=codice id=codice placeholder='Codice a barre' required>
                        </div>
                        <div>
                            <label for=prezzo>Prezzo(€) = </label>
                            <input type=number name=prezzo id=prezzo placeholder='Prezzo' min=0.01 step=0.01 required>
                        </div>
                        <div>
                            <label for=quantita>Quantità = </label>
                            <input type=number name=quantita id=quantita placeholder='Quantità' min=0 step=1 required>
                        </div> ";
                switch($tipo) {
                    /* Videogiochi fisici - 
                    una piattaforma di destinazione (PlayStation, Xbox, Nintendo Switch)
                    un genere (azione, avventura, sport); */
                    case 1:
                        echo "<div>
                            <p>Piattaforma di destinazione</p>
                            <input type=checkbox name='parametro1[]' id=playstation value=playStation>
                            <label for=playstation>PlayStation</label><br>
                        </div>
                        <div>
                            <input type=checkbox name='parametro1[]' id=xbox value=xbox>
                            <label for=xbox>Xbox</label><br>
                        </div>
                        <div>
                            <input type=checkbox name='parametro1[]' id=nintendo value=nintendo>
                            <label for=nintendo>Nintendo Switch</label>
                        </div>
                        <div>
                            <p>Genere</p>
                            <input type=checkbox name='parametro2[]' id=azione value=azione>
                            <label for=azione>Azione</label><br>
                        </div>
                        <div>
                            <input type=checkbox name='parametro2[]' id=avventura value=avventura>
                            <label for=avventura>Avventura</label><br>
                        </div>
                        <div>
                            <input type=checkbox name='parametro2[]' id=sport value=sport>
                            <label for=sport>Sport</label>
                        </div>";
                    break;
                    /* Videogiochi digitali - 
                    dimensione del download in gigabyte
                    piattaforma digitale di distribuzione (Steam, Epic Games, PlayStation Store) */
                    case 2:
                        echo "<div>
                                <label for=dimensioni>Dimensioni (GB) = </label>
                                <input type=number name=parametro1 id=dimensioni placeholder='Dimensioni' min=0 step=1 required>
                            </div>
                            <div>
                                <p>Piattaforma</p>
                                <input type=checkbox name='parametro2[]' id=steam value=steam>
                                <label for=steam>Steam</label><br>
                                <input type=checkbox name='parametro2[]' id=epic value=epic>
                                <label for=epic>Epic Games</label><br>
                                <input type=checkbox name='parametro2[]' id=playstationstore value=playStationStore>
                                <label for=playstationstore>PlayStation Store</label>
                            </div>";
                        break;
                    /* Accessori - 
                    tipo (controller, cuffie, tastiera)
                    compatibilità con le diverse console */
                    case 3:
                        echo "<div>
                                <label for=tipo>Tipo = </label>
                                <select name=parametro1 id=tipo>
                                    <option value=controller>Controller</option>
                                    <option value=cuffie>Cuffie</option>
                                    <option value=tastiera>Tastiera</option>
                                </select>
                            </div>
                            <div>
                                <p>Compatibilità</p>
                                <input type=checkbox name='parametro2[]' id=playstation value=playStation>
                                <label for=playstation>PlayStation</label><br>
                                <input type=checkbox name='parametro2[]' id=xbox value=xbox>
                                <label for=xbox>Xbox</label><br>
                                <input type=checkbox name='parametro2[]' id=nintendo value=nintendo>
                                <label for=nintendo>Nintendo Switch</label>
                            </div>";
                        break;       
                }
                echo "<input type=submit name=inserisci value=INSERISCI />";
                echo "</form>";

            //Il primo form mostrato fa scegliere il tipo di prodotto da aggiungere
            } elseif(!isSet($_SESSION["tipo"])) {
                echo "<h3>Inserisci il tipo di prodotto da aggiungere</h3>";
                echo "<form name=formTipoProdotto action=AggiungiProdotto.php method=post>
                        <div>
                            <input type=radio name=tipo id=fisici value=1 checked>
                            <label for=fisici>Videogioco fisico</label>
                        </div>
                        <div>
                            <input type=radio name=tipo id=digitale value=2 >
                            <label for=digitale>Videogioco digitale</label>
                        </div>
                        <div>
                            <input type=radio name=tipo id=accessorio value=3 >
                            <label for=accessorio>Accessorio</label>
                        </div>
                        <input type=submit name=prosegui value=PROSEGUI />
                    </form>";
            } else {
                //Se ci sono errori o si esce dalla pagina, svuota il campo tipo e si rifa da capo dal primo form
                unset($_SESSION['tipo']);
                if(isSet($_REQUEST["err"])) {
                    $err=$_REQUEST["err"];
                    header("location: AggiungiProdotto.php?err=$err");
                    die();
                }
                header("location: AggiungiProdotto.php");
                die();
            }
            ?>
        </p>
        <a href="../HomepageAdmin.php">HOMEPAGE</a>
    </body>
</html>