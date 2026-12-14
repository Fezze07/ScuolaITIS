<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->

<?php
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    }
    require_once "Funzioni.php";
    //Prendi Parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $password=md5(trim($_REQUEST["password"]));
    //verifica parametri
    $livello=verificaLogin($nomeUtente, $password);
    switch($livello) {
        case -1:
            header("location: Login.php?nomeUtente=$nomeUtente&err=1");
            die();
        case 0: 
            header("location: HomepageAmministratori.php?nomeUtente=$nomeUtente");
            die();
        case 1: 
            header("location: HomepageClienti.php?nomeUtente=$nomeUtente");
            die();    
    }
?>