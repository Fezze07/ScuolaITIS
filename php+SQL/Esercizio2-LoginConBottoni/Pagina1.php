<!--Cisera Federico 5DIT - 02/10/2025
Pagina di login iniziale -->

<!DOCTYPE html>
<html>
    <head>
        <title> Pagina Di Login </title>
    </head>
    <body>
        <h1>Inserisci i tuoi dati nel Form</h1>
        <p>Codice 1 = Login Sbagliato</p>
        <p>Codice 2 = Accesso Sbagliato</p>

        <?php
            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>!! Hai sbagliato nome o password, riprova !!</h1>";
                        break;
                    case 2:
                        echo "<h1>!! Devi prima fare l'accesso !!</h1>";
                        break;
					case 3:
                        echo "<h1>!! Numero random della CPU sbagliato !!</h1>";
                        break;
					case 4:
                        echo "<h1>!! Risultato Gioco Inatteso!!</h1>";
                        break;
                    default:
                        echo "<h1>!! Errore Inatteso !!</h1>";
                        break;
                }
            } 
        ?>
        <p>es: username=Federico, password=pass</p>
        <p>
            <form name="formLogin" action="Pagina2.php" method="get">
                <label for="nomeUtente"> Nome Utente : </label>
                <input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il tuo Nome" required/>
                <label for="password"> Password : </label>
                <input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
                <input type="submit" name="Invia Dati" value="Login"/>
            </form>
        </p>
    </body>    
</html>