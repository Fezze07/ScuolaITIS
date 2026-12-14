<?php
	require_once "funzioni.php";
	session_start();
	
	if(!isSet($_REQUEST["invia"])){
		header("location: login.php?err=1");
		session_destroy();
		die();
	}
	
	$nomeUtente =trim($_REQUEST["nomeUtente"]);
	$password = md5(trim($_REQUEST["password"]));
	
	$user = verificaLogin($nomeUtente, $password);
	if($user == null){
		header("location: login.php?err=2");
		session_destroy();
		die();
	}else{
		$_SESSION['user'] = $user;
		header("location: homeUtente.php");
		die();
	}
	
?>