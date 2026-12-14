<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 2 - Controllo Login 1-->

<?php 
    if(!isSet($_REQUEST["nomeUtente1"])) {
        //No Login
        header("location: Pagina1.php?err=2");
        die();
    } else {
        $nomeUtente1=$_REQUEST["nomeUtente1"];
        $password=$_REQUEST["password"];
        $sceltaGiocatore1=$_REQUEST["gioco"];
        //Controllo Nome Utente + Password
        if($nomeUtente1=="Federico" && $password=="pass") {
            //giusto
            header("location: Pagina3.php?nomeUtente1=$nomeUtente1&sceltaGiocatore1=$sceltaGiocatore1");
            die();
        } else {
            //sbagliato
            header("location: Pagina1.php?err=1");
            die();
        }
    }
?>