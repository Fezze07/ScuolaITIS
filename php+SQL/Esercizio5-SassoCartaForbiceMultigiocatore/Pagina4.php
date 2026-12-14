<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 4 - Controllo Login 2 + Controllo 1 Partita-->

<?php 
    if(!isSet($_REQUEST["nomeUtente1"])) {
        //No Login
        header("location: Pagina1.php?err=2");
        die();
    } else {
        //Dati Giocatore 1
        $nomeUtente1=$_REQUEST["nomeUtente1"];
        $sceltaGiocatore1=$_REQUEST["sceltaGiocatore1"];
        //Dati Giocatore 2
        $nomeUtente2=$_REQUEST["nomeUtente2"];
        $password=$_REQUEST["password"];
        $sceltaGiocatore2=$_REQUEST["gioco"];
        //Vittorie
        $vinteGiocatore1=0;
        $vinteGiocatore2=0;
        $numPartita=1;

        //Controllo Nome Utente + Password (giocatore 2)
        if($nomeUtente2=="Clara" && $password=="pass") {
            //giusto

            //caso parità
            if($sceltaGiocatore1==$sceltaGiocatore2) {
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
                                $vinteGiocatore1=1;
                                break;
                            case "carta":
								$risultato="Vinto $nomeUtente2";
                                $vinteGiocatore2=1;
                                break;
                        }
                        header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
                        die();
                        break;

                    //Giocatore 1 = CARTA    
                    case "carta":
                        switch($sceltaGiocatore2) {
                            case "sasso":
								$risultato="Vinto $nomeUtente1";
                                $vinteGiocatore1=1;
                                break;
                            case "forbice":
								$risultato="Vinto $nomeUtente2";
                                $vinteGiocatore2=1;
                                break;
                        }
                        header("location: Pagina5.php?nomeUtente1=$nomeUtente1&nomeUtente2=$nomeUtente2&vinteGiocatore1=$vinteGiocatore1&vinteGiocatore2=$vinteGiocatore2&numPartita=$numPartita&risultato=$risultato");
                        die();
                        break;   

                    //Giocatore 1 = FORBICE    
                    case "forbice":
                        switch($sceltaGiocatore2) {
                            case "carta":
								$risultato="Vinto $nomeUtente1";
                                $vinteGiocatore1=1;
                                break;
                            case "sasso":
								$risultato="Vinto $nomeUtente2";
                                $vinteGiocatore2=1;
                                break;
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
        } else {
            //Sbagliato Login
            header("location: Pagina3.php?err=1");
            die();
        }
    }
?>