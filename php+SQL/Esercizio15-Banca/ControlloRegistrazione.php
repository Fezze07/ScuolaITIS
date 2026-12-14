<!-- 
CISERA FEDERICO 5DIT - 12/11/2025
Pagina Controllo Registrazione
-->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
		header("location: Login.php?err=2");
        die();
	}
    require "Funzioni.php";
    //Prendi Parametri
    $nomeUtente=$_REQUEST["nomeUtente"];
    $password=md5(trim($_REQUEST["password"]));
    $confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

    if($password!=$confermaPassword) {
        header("location: Registrazione.php?err=1&nomeUtente=$nomeUtente");
        die();
    }

    //Cerco se il nome utente esiste già
    $f=apriFile("Clienti.php", "r");
    //Ritorna VERO se l'utente esiste
    if(cercaUtente($f, $nomeUtente)) {
        header("location: Registrazione.php?err=2&nomeUtente=$nomeUtente");
        fclose($f);
        die();
    } else {
        $f=apriFile("Amministratori.php", "r");
        if(cercaUtente($f, $nomeUtente)) {
            header("location: Registrazione.php?err=2&nomeUtente=$nomeUtente");
            fclose($f);
            die();
        }
    }
    //Se è tutto apposto, lo scrivo nel file
    $f=apriFile("Clienti.php", "a");
    // 0 -> Livello Clienti --- NomeUtente/Password/Livello 
    $testo="$nomeUtente#$password#0\n";
    fwrite($f, $testo);
    fclose($f);
    header("location: Login.php?&nomeUtente=$nomeUtente");
    die();
?>