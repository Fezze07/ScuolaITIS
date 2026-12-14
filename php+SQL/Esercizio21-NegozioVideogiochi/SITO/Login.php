<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
    session_start();
    require_once "Funzioni.php";
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) : "";
    isSet($_SESSION["nomeUtente"]) ? header("location: HomepageClienti.php") : "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Login</h1>
        <h3>Esegui il login qua sotto per accedere a tutte le funzionalità</h3>
        <p>Federico Admin, Clara Utente, password = a</p>
        <p>
            <form name=formLogin action=LoginControllo.php method=post>
                <div>
                    <label for=nomeUtente>Nome Utente :</label>
                    <input type=text name=nomeUtente id=nomeUtente 
                    <?php 
                        if(isSet($_REQUEST["nomeUtente"])) {
                            $nomeUtente=trim($_REQUEST["nomeUtente"]);
                            echo "value=$nomeUtente";
                        } else {
                            echo "placeholder=\"Inserisci il nome utente\"";
                        }
                    ?>   required/>
                </div>
                <div>
                    <label for=password>Password :</label>
                    <input type=password name=password id=password placeholder="Inserisci la password" required/>
                </div>
                <input type=submit name=login value=LOGIN />
            </form>
        </p>
        <h3>Oppure registrati qua sotto se sei nuovo</h3>
        <p>
            <form name=formRegistrazione action=Registrazione.php method=post>
                <div>
                    <label for=nomeUtenteRegistrazione>Nome Utente :</label>
                    <input type=text name=nomeUtente id=nomeUtenteRegistrazione placeholder="Inserisci il nome utente" required/>
                </div>
                <div>
                    <label for=passwordRegistrazione>Password :</label>
                    <input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required/>
                </div>
                <div>
                    <label for=confermaPassword>Conferma la password :</label>
                    <input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required/>
                </div>
                <input type=submit name=login value=REGISTRATI />
            </form>
        </p>
    </body>
</html>