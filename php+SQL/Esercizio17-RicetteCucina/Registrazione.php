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
    $confermaPassword=md5(trim($_REQUEST["confermaPassword"]));
    //verifica parametri
    if($password!=$confermaPassword) {
        header("location: Login.php?nomeUtente=$nomeUtente&err=3");
        die();
    }
    if(verificaUtente($nomeUtente)) {
        header("location: Login.php?nomeUtente=$nomeUtente&err=4");
        die();
    }
    aggiungiUtente($nomeUtente, $password, 1);
    header("location: Login.php?nomeUtente=$nomeUtente");
    die();
?>