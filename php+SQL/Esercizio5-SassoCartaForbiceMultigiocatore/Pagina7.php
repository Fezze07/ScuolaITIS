<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 7 - Controllo Vittorie, se uguale a 3 redirect pagina vincitori -->

<?php
    if(!isSet($_REQUEST["nomeUtente1"])) {
        header("location: Pagina1.php?err=2");
        die();
    } else {
        //Prendi Dati
        $nomeUtente1=$_REQUEST["nomeUtente1"];
        $nomeUtente2=$_REQUEST["nomeUtente2"];
        $vinteGiocatore1=$_REQUEST["vinteGiocatore1"];
        $vinteGiocatore2=$_REQUEST["vinteGiocatore2"];
        $numPartita=$_REQUEST["numPartita"];
        $sceltaGiocatore1=$_REQUEST["sceltaGiocatore1"];
        $sceltaGiocatore2=$_REQUEST["gioco"];
		$risultato=$_REQUEST["risultato"];


        //LOGICA PARTITA
        //caso parità
        if($sceltaGiocatore1==$sceltaGiocatore2) {
            $numPartita=$numPartita+1;
			$risultato="Pareggio";
            header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
            die();
        } else {
            switch($sceltaGiocatore1) {
                //Giocatore 1 = SASSO
                case "sasso":
                    switch($sceltaGiocatore2) {
                        case "forbice":
							$risultato="Vinto $nomeUtente1";
                            $vinteGiocatore1=$vinteGiocatore1+1;
                            break;
                        case "carta":
							$risultato="Vinto $nomeUtente2";
                            $vinteGiocatore2=$vinteGiocatore2+1;
                            break;
                    }
                    $numPartita=$numPartita+1;
                     if($vinteGiocatore1==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente1&perdente=$nomeUtente2&numPartita=$numPartita");
                        die();
                    } 
                    if($vinteGiocatore2==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente2&perdente=$nomeUtente1&numPartita=$numPartita");
                        die();
                    }
                    header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
                    die();
                    break;

                //Giocatore 1 = CARTA    
                case "carta":
                    switch($sceltaGiocatore2) {
                        case "sasso":
							$risultato="Vinto $nomeUtente1";
                            $vinteGiocatore1=$vinteGiocatore1+1;
                            break;
                        case "forbice":
							$risultato="Vinto $nomeUtente2";
                            $vinteGiocatore2=$vinteGiocatore2+1;
                            break;
                    }
                    $numPartita=$numPartita+1;
                     if($vinteGiocatore1==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente1&perdente=$nomeUtente2&numPartita=$numPartita");
                        die();
                    } 
                    if($vinteGiocatore2==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente2&perdente=$nomeUtente1&numPartita=$numPartita");
                        die();
                    }
                    header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
                    die();
                    break;   

                //Giocatore 1 = FORBICE    
                case "forbice":
                    switch($sceltaGiocatore2) {
                        case "carta":
							$risultato="Vinto $nomeUtente1";
                            $vinteGiocatore1=$vinteGiocatore1+1;
                            break;
                        case "sasso":
							$risultato="Vinto $nomeUtente2";
                            $vinteGiocatore2=$vinteGiocatore2+1;
                            break;
                    }
                    $numPartita=$numPartita+1;
                     if($vinteGiocatore1==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente1&perdente=$nomeUtente2&numPartita=$numPartita");
                        die();
                    } 
                    if($vinteGiocatore2==3) {
                        header("location: Pagina8.php?vincitore=$nomeUtente2&perdente=$nomeUtente1&numPartita=$numPartita");
                        die();
                    }
                    header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
                    die();
                    break; 

                default:
                    //Mandiamo su Errore Inatteso
                    header("location: Pagina1.php?err=3");
                    die();
                    break;         
            }
        }
    }
?>