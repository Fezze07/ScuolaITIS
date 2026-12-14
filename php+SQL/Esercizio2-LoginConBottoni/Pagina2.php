<!--Cisera Federico 5DIT - 02/10/2025
Pagina di controllo Dati -->

<?php
/*Esempio = Nome Utente = Federico Password = pass
Codice 1 = Login Sbagliato
Codice 2 = Accesso Sbagliato*/

if(!isSet($_REQUEST["nomeUtente"])) {
    header("location: Pagina1.php?err=2");
    die();

} else {
    $nomeUtente=$_REQUEST["nomeUtente"];
    $password=$_REQUEST["password"];

    if(($nomeUtente=="Federico") && ($password=="pass")) {
        header("location: Pagina3.php?nomeUtente=$nomeUtente");
    } else {
        header("location: Pagina1.php?err=1");
    }
}
?>
