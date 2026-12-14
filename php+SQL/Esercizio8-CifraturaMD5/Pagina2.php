<!--Cisera Federico 5DIT - 20/10/2025
Pagina di controllo Dati 
Uso MD5 da Tools -> MD5 
-->

<?php
/*Esempio = Nome Utente = Federico Password = pass
Codice 1 = Login Sbagliato
Codice 2 = Accesso Sbagliato*/

if(!isSet($_REQUEST["nomeUtente"])) {
    header("location: Pagina1.php?err=2");
    die();

} else {
    $nomeUtente=$_REQUEST["nomeUtente"];
    $password=md5($_REQUEST["password"]);

    if(($nomeUtente=="Federico") && ($password=="1a1dc91c907325c69271ddf0c944bc72")) {
        header("location: Pagina3.php?nomeUtente=$nomeUtente");
    } else {
        header("location: Pagina1.php?err=1");
    }
}
?>
