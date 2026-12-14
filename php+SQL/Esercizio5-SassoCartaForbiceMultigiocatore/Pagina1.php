<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 1 - Login Giocatore 1 + Scelta Sasso Carta Forbice-->

<!DOCTYPE html>
<html>
    <head>
        <title>Login Giocatore 1</title>
    </head>

    <body>
        <?php
            if(isSet($_REQUEST["err"])) {
                $err=$_REQUEST["err"];
                switch($err) {
                    case 1:
                        echo "<h1>Codice 1 = Errore di Login</h1>";
                        break;
                    case 2:
                        echo "<h1>Codice 2 = Errore di Accesso</h1>";
                        break;
                    default: 
                        echo "<h1>Errore inatteso</h1>";
                        break;
                }
            }
        ?>

        <h2>Benvenuto Giocatore 1, inserisci le tue credenziali: </h2>
        <p>Nome Utente = Federico, Password = pass </p>
        <p>
            <form name="LoginGiocatore1" action="Pagina2.php" method="post">
                <div>
					<label for="nomeUtente1">Nome Utente : </label>
					<input type="text" name="nomeUtente1" id="nomeUtente1" placeholder="Inserisci il nome Utente" required/>
				</div>
				<div>
					<label for="password">Password : </label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				
                <div>
                    <p>Scegli un'opzione : </p>
                    <input type="radio" name="gioco" id="sasso" value="sasso" checked/>
                    <label for="sasso">Sasso</label>
                    <input type="radio" name="gioco" id="carta" value="carta"/>
                    <label for="sasso">Carta</label>
                    <input type="radio" name="gioco" id="forbice" value="forbice"/>
                    <label for="sasso">Forbice</label>
                </div>
                <input type="submit" name="invia" value="Invia"/>
            </form>
        </p>
    </body>
</html>