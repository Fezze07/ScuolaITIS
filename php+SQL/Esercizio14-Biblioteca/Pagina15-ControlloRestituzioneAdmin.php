<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 15 - Controllo Restituzione Libro
-->

<?php
    if(!isSet($_REQUEST["email"])) {
        header("location: Pagina1-Login.php?err=2");
        die();
    } 
    $email=$_REQUEST["email"];
    $ISBN=$_REQUEST["ISBN"];
    require "Funzioni.php";

    //Apro il file Biblioteca.bib per controllare se l'ISBN esiste
    if(!controllaISBN($ISBN)) {
        header("location: Pagina14-ForzaRestituzione.php?email=$email&err=1");
        die();
    }
    $proprietario=controllaProprietario($ISBN);
    if($proprietario=="Biblioteca") {
        header("location: Pagina14-ForzaRestituzione.php?email=$email&err=2");
        die();
    }
    forzaRestituzione($ISBN, $proprietario);
    header("location: Pagina14-ForzaRestituzione.php?email=$email");
    die();
?>