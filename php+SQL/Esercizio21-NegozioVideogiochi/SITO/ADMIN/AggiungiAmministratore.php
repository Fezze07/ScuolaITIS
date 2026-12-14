<?php
    /*CISERA FEDERICO 5DIT 08/01/2026*/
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
        <title>Aggiungi amministratore</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Aggiungi amministratore</h1>
        <h3>Inserisci i dati qua sotto</h3>
        <p>
            <form name=formRegistrazione action=AggiungiAmministratoreControllo.php method=post>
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