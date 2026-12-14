<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 3 - Login Giocatore 2 + Scelta Sasso Carta Forbice-->

<!DOCTYPE html>
<html>
    <head>
        <title>Login Giocatore 2</title>
    </head>

    <body>
        <?php
            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>Codice 1 = Errore di Login</h1>";
                        break;
                    default: 
                        echo "<h1>Errore inatteso</h1>";
                        break;
                }
            } else {
                if(!isSet($_REQUEST["nomeUtente1"])) {
                    //No Nome Utente
                    header("location: Pagina1.php?err=2");
                    die();
                } else {
                    $nomeUtente1=$_REQUEST["nomeUtente1"];
                    $sceltaGiocatore1=$_REQUEST["sceltaGiocatore1"];
                }
            }
        ?>

        <h2>Benvenuto Giocatore 2, inserisci le tue credenziali: </h2>
        <p>Nome Utente = Clara, Password = pass </p>
        <p>
            <form name="LoginGiocatore2" action="Pagina4.php" method="post">
                <div>
                    <label for="nomeUtente2">Nome Utente : </label>
                    <input type="text" name="nomeUtente2" id="nomeUtente2" placeholder="Inserisci il nome Utente" required/>
                </div>

                <div>
                    <label for="password">Password : </label>
                    <input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
                </div>

                <div>
                    <p>Scegli un'opzione : </p>
                    <input type="radio" name="gioco" id="sasso" value="sasso" checked/>
                    <label for="sasso">Sasso</label>
                    <input type="radio" name="gioco" id="carta" value="carta" />
                    <label for="sasso">Carta</label>
                    <input type="radio" name="gioco" id="forbice" value="forbice" />
                    <label for="sasso">Forbice</label>
                </div>
                
                <input type="hidden" name="nomeUtente1" value="<?php echo $nomeUtente1; ?>"/>
                <input type="hidden" name="sceltaGiocatore1" value="<?php echo $sceltaGiocatore1; ?>"/>

                <input type="submit" name="invia" value="Invia"/>
            </form>
        </p>
    </body>
</html>