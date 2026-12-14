<!-- CISERA FEDERICO 5DIT  - 26/11/2025 -->

<?php 
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Login.php?err=2");
        die();
    }
    require_once "Funzioni.php";
    $nomeUtente=trim($_REQUEST["nomeUtente"]);
    $ricetta=trim($_REQUEST["ricetta"]);
    $ingredienti=$_REQUEST["ingredienti"];
    //Controllo se c'è almeno un ingrediente
    $flag=false;
    foreach($ingredienti as $chiave => $ingrediente) {
        if($ingredienti!="") {
            $flag=true;
        }
    }
    if(!$flag) {
        header("location: AggiungiRicetta.php?nomeUtente=$nomeUtente&err=6");
        die();
    }
    //Sostituisce carattere
    $ricetta=sostituisciCarattere($ricetta, " ", "_");
    if(verificaRicetta($ricetta)) {
        header("location: AggiungiRicetta.php?nomeUtente=$nomeUtente&err=7");
        die();
    }
    creaRicetta($ricetta, $ingredienti);
    header("location: AggiungiRicetta.php?nomeUtente=$nomeUtente");
    die();
?>
		
                
            