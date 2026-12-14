<?php
    /*CISERA FEDERICO 5DIT 01/04/2026*/
    session_start();
    require_once "Funzioni.php";
    isSet($_SESSION["nomeUtente"]) ? header("location: HomepageClienti.php") : "";
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    } 

    //Prendi parametri
    $nomeUtente=trim($_REQUEST["nomeUtente"]) ?? "";
    $password=md5(trim($_REQUEST["password"])) ?? "";

    $user=verificaLogin($nomeUtente, $password);
	
	//Se user è null, il login non è avvenuto
    if($user== null) {
		
		//Mando in errore
		header("location: Login.php?err=1");
		session_destroy();
        die();
	} else {
		
		//Altrimenti  utilizzo i parametri di user in sessione
		$_SESSION["nomeUtente"]=$user['nomeUtente'];
		$_SESSION["codUtente"]=$user['codUtente'];
        header("location: HomepageClienti.php");
        die();
	}
?>