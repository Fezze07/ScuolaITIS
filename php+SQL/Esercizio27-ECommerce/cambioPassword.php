<?php
session_start();
if (!isset($_SESSION['user']['Nome'])) {
	header("location:login.php?err=6");
	session_destroy();
	die();
}
require_once "funzioni.php";

$codUtente = $_SESSION['user']['CodUtente'];
$vecchia = md5(trim($_REQUEST['vecchia']));
$nuova1 = md5(trim($_REQUEST['nuova1']));
$nuova2 = md5(trim($_REQUEST['nuova2']));

if ($nuova1 != $nuova2) {
	header("location:homeUtente.php?err=4");
	die();
}

if ($nuova1 == $vecchia) {
	header("location:homeUtente.php?err=7");
	die();
}
if (cambiaPassword($codUtente, $vecchia, $nuova1)) {
	//Corretto
	header("location:homeUtente.php?err=10");
} else {
	header("location:homeUtente.php?err=11");
}
die();
?>