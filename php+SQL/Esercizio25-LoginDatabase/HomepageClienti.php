<?php
    /*CISERA FEDERICO 5DIT 01/04/2026*/
    session_start();
    require_once "Funzioni.php";
    if(!isSet($_SESSION["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    }
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) :  "";
	$nomeUtente=$_SESSION["nomeUtente"];
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Homepage Clienti</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Videogiochi Cisera - Homepage Clienti</h1>
		<h3>Benvenuto <?php echo $nomeUtente; ?> </h3>
		
		<h3>Cambia la password qui:</h3>
        <p>
            <form name=formPassword action=CambiaPassword.php method=post>
                <div>
                    <label for=vecchiaPassword>Vecchia password :</label>
                    <input type=password name=vecchiaPassword id=vecchiaPassword placeholder="Inserisci la vecchia password" required/>
                </div>
                <div>
                    <label for=nuovaPassword>Nuova password :</label>
                    <input type=password name=nuovaPassword id=nuovaPassword placeholder="Inserisci la nuova password" required/>
                </div>
                <div>
                    <label for=confermaPassword>Conferma la password :</label>
                    <input type=password name=confermaPassword id=confermaPassword placeholder="Conferma la nuova password" required/>
                </div>
                <input type=submit name=login value=CAMBIA />
            </form>
        </p>
        <a href="Logout.php">LOGOUT</a>
    </body>
</html>