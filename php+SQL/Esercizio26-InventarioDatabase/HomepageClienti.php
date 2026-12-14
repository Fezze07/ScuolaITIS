<?php 
    /*
    Cisera Federico 5DIT - 07/04/2026
    */
    session_start();
    require_once "Funzioni.php";
    !isSet($_SESSION["nomeUtente"]) ? header("location: Login.php?err=2") : "";
    isSet($_REQUEST["err"]) ? stampaErrori($_REQUEST["err"]) : "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Homepage Clienti</title>
        <style>
            .err {
                color:red;
            }
        </style>
    </head>
    <body>
        <h1>Cisera Networks - Homepage Clienti</h1>
        <a href=Logout.php>LOGOUT</a>
    </body>
</html>