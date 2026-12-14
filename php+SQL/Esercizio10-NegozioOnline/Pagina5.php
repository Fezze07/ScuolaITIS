<!-- Cisera Federico 5DIT 21/10/2025

Pagina 5 - Controllo Ricarica Credito -->

<?php 
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    } else {
        //Prendo Parametri
        $credito=$_REQUEST["credito"];
        $nomeUtente=$_REQUEST["nomeUtente"];

        $credito=$credito+100;
        header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito");
        die();
    }
?>    
       