<?php
	/*CISERA FEDERICO 5DIT - 20/01/2026*/
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_REQUEST["scegliPersonal"])) {
		header("location: Login.php?err=2");
		die();
	}
	//Prendi parametri
    $emailPersonalTrainer=trim($_REQUEST["scegliPersonal"]);
    $email=trim($_SESSION["email"]);
    aggiungiPersonalTrainer($email, $emailPersonalTrainer);
	header("location: HomepageClienti.php");
    die();
?>