<!--Cisera Federico 5DIT - 03/10/2025
Pagina 2 - Controllo Dati -->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    } else {
        $nomeUtente=$_REQUEST["nomeUtente"];
        $password=$_REQUEST["password"];
        if(($nomeUtente=="Federico") && ($password=="pass")) {
            header("location: Pagina3.php?nomeUtente=$nomeUtente");
            die();
        } else {
            header("location: Pagina1.php?err=1");
            die();
        }
    }
?>