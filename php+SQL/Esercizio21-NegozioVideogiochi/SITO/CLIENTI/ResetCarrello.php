<?php
    session_start();
    unset($_SESSION["listaProdotti"]);
    header("location: CompraProdotto.php");
    die();
?>