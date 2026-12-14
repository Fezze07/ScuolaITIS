<?php
	require_once "funzioni.php";
	session_start();
	if(!isSet($_REQUEST["registrazione"])){
		header("location: login.php?err=3");
		session_destroy();
		die();
	}
	
	$nomeUtente =trim($_REQUEST["nomeUtente"]);
	$nome =trim($_REQUEST["nome"]);
	$password = md5(trim($_REQUEST["password"]));
	$confPassword = md5(trim($_REQUEST["confPassword"]));
	
	require_once "funzioni.php";
	if($password != $confPassword){
		header("location:login.php?err=4");
		die();
	}
	$r = inserisciUtente($nomeUtente, $nome, $password);
	if($r == 1062){
		header("location:login.php?err=1062");
		die();
		
	}
	$_SESSION['user'] = $r;
	header("location:homeUtente.php");
	die();
?>