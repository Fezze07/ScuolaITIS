<!--Cisera Federico 5DIT - 03/10/2025
L'utente, dopo il login, deve scegliere un numero da 1 a 5 e se scegliere PARI o DISPARI
La CPU, in modo randomico, dovrà allo stesso modo scegliere un numero, diverso da quello dell'utente.
Stampare il vincitore. 
Pagina 1 - Login -->

<!DOCTYPE html>
<html>
    <head>
        <title>Pagina di Login </title>
    </head>
    <body>
        <p>Errore 1 : Login </p>
        <p>Errore 2 : Accesso </p>
        <p>Errore 3 : Numero Sbagliato </p>
        <?php
            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1: 
                        echo "<h1>Errore di Login</h1>";
                        break;
                    case 2: 
                        echo "<h1>Errore di Accesso</h1>";
                        break;
                    case 3:
                        echo "<h1>Non hai inserito un numero valido!</h1>";
                        break;
                    default: 
                        echo "<h1>Errore Inatteso</h1>";
                        break;
                }
            }
        ?>
        <p>NomeUtente = Federico Password = pass</p>
        <p>Inserisci i tuoi dati : </p>
        <p>
            <form name="formLogin" action="Pagina2.php" method="post">
                <label for="nomeUtente">Nome Utente</label>
                <input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il nome"/>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Inserisci la password"/>
                <input type="submit" name="invia" value="Invia"/>
            </form>
        </p>
    </body>
</html>