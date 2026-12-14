<!-- Cisera Federico 5DIT 21/10/2025

Pagina 2 - Controllo Login -->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    } else {
        //Porto la Password crittografata con MD5
        $nomeUtente=$_REQUEST["nomeUtente"];
        $password=md5(trim($_REQUEST["password"]));

        if(($nomeUtente=="Cisera") && ($password=="dc647eb65e6711e155375218212b3964")) {
            $credito=500;
            header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito");
            die();
        } else {
            header("location: Pagina1.php?err=1");
            die();
        }
    }
?>