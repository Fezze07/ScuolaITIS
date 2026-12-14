<!-- Cisera Federico 5DIT 21/10/2025
Negozio Online: ogni cliente, dopo login deve visualizzare il credito iniziale di 500 €
e da un menu a tendina i prodotti con i prezzi e la quantita da inserire.
Tutto quello acquistato deve essere mostrato nella lista. 
Implementare la funzionalita di ricarica credito (+100€).

Pagina 1 - Login -->

<!DOCTYPE html>
<html>
    <head>
        <title>Pagina Login</title>
    </head>

    <body>
        <?php
            //Controllo Errori
            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>Codice 1: Errore di Login</h1>";
                        break;
                    case 2:
                        echo "<h1>Codice 2: Errore di Accesso</h1>";
                        break;  
                    default:
                        echo "<h1>Errore Generico</h1>";
                        break;      
                }
            }
        ?>

        <h1>Negozio ONLINE</h1>
        <h3>Esegui il Login per proseguire!</h3>
        <p>Username = Cisera, Password= Password </p>

        <p>
            <form name="formLogin" action="Pagina2.php" method="post">
                <div>
                    <label for="nomeUtente">Nome Utente :</label>
                    <input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il Nome Utente"/>
                </div>
                <div>
                    <label for="password">Password :</label>
                    <input type="password" name="password" id="password" placeholder="Inserisci la password"/>
                </div>
                <input type="submit" name="invia" value="Invia"/>
            </form>
        </p>
    </body>
</html>