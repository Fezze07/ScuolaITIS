<?php 
    /*
    Cisera Federico 5DIT - 07/04/2026
    MODELLO LOGICO
        Utenti (CodUtente, NomeUtente, Password, Tipo(Cliente, Admin) )
        Prodotti (CodProdotto, NomeProdotto, Prezzo, Categoria(Hardware, Software, Accessori) )
        Ordini (CodOrdine, FK_Utente, FK_Prodotto, Quantita, Sconto, Data, Stato(Attivo, Concluso) )
    */
    session_start();
    require_once "Funzioni.php";
    isSet($_SESSION["nomeUtente"]) ? reindirizzaUtente($_SESSION["nomeUtente"]) : "";
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) : "";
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
        <h1>Cisera Networks - Login</h1>
        <h3>Effettua il login per entrare nel sito:</h3>
        <p>
            <form name=formLogin action=LoginControllo.php method=post>
                <div>
                    <label for=nomeUtente>Nome Utente: </label>
                    <input type=text name=nomeUtente id=nomeUtente 
                    <?php
                        if(isSet($_REQUEST["nomeUtente"])) {
                            $nomeUtente=$_REQUEST["nomeUtente"];
                            echo "value=$nomeUtente";
                        } else {
                            echo "placeholder='Inserisci il nome utente'";
                        }
                    ?>
                    required >
                </div>
                <div>
                    <label for=password>Password: </label>
                    <input type=password name=password id=password placeholder="Inserisci la password" required>
                </div>
                <input type=submit name=login value=LOGIN /> 
            </form>
        </p>
        <h3>Oppure registrati qua sotto:</h3>
        <p>
            <form name=formRegistrazione action=Registrazione.php method=post>
                <div>
                    <label for=nomeUtenteRegistrazione>Nome Utente: </label>
                    <input type=text name=nomeUtente id=nomeUtenteRegistrazione placeholder="Inserisci il nome utente" required >
                </div>
                <div>
                    <label for=passwordRegistrazione>Password: </label>
                    <input type=password name=password id=passwordRegistrazione placeholder="Inserisci la password" required>
                </div>
                <div>
                    <label for=confermaPassword>Conferma la password: </label>
                    <input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la password" required>
                </div>
                <input type=submit name=registrazione value=REGISTRATI /> 
            </form>
        </p>
    </body>
</html>