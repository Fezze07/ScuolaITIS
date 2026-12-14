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
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $password=md5(trim($_REQUEST["password"]));
    $confermaPassword=md5(trim($_REQUEST["confermaPassword"]));

    if($password!=$confermaPassword) {
        header("location: Login.php?err=3");
        die();
    }

    //Aggiungo l'utente al DB
    $res=aggiungiUtente($nomeUtente, $password);
	
	//In caso dia errori la risposta (nome utente già esiste)
	if($res==1062) {
		header("location: Login.php?err=4");
		die();
	}
	
	if($res!=0)	{
		//Errore inatteso
		header("location: Login.php?err=9999");
		die();
	}  
	
	//Se è tutto corretto faccio rifare il login
	header("location: Login.php?nomeUtente=$nomeUtente");
	die();
?>