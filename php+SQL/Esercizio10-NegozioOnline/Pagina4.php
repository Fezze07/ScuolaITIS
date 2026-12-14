<!-- Cisera Federico 5DIT 21/10/2025

Pagina 4 - Controllo Acquisti -->

<?php 
    if(!isSet($_REQUEST["nomeUtente"])) {
        header("location: Pagina1.php?err=2");
        die();
    } else {
        //Prendo Parametri
        $credito=$_REQUEST["credito"];
        $quantita=$_REQUEST["quantita"];
        $prodotti=$_REQUEST["prodotti"];
        $nomeUtente=$_REQUEST["nomeUtente"];
        
        if($prodotti==-1) {
            //Caso Scegli
            header("location: Pagina3.php?err=3&nomeUtente=$nomeUtente");
            die();
        } else {
            switch($prodotti) {
                case 0:
                    //Libro - 15 euro
                    $costo=$quantita*15;
                    if(($credito-$costo)>=0) {
                        $credito=$credito-$costo;
                        if($quantita==1) {
                            $riepilogo="<p>Hai acquistato 1 libro al costo unitario di 15 euro, TOTALE = $costo</p>";
                        } else {
                            $riepilogo="<p>Hai acquistato $quantita libri al costo unitario di 15 euro, TOTALE = $costo</p>";
                        }
                        header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito&riepilogo=$riepilogo");
                        die();
                    } else {
                        header("location: Pagina3.php?err=4&nomeUtente=$nomeUtente&credito=$credito");
                        die();
                    }
                    break;
                case 1:
                    //Penna - 2 euro
                    $costo=$quantita*2;
                    if(($credito-$costo)>=0) {
                        $credito=$credito-$costo;
                        if($quantita==1) {
                            $riepilogo="<p>Hai acquistato 1 penna al costo unitario di 2 euro, TOTALE = $costo</p>";
                        } else {
                            $riepilogo="<p>Hai acquistato $quantita penne al costo unitario di 2 euro, TOTALE = $costo</p>";
                        }
                        header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito&riepilogo=$riepilogo");
                        die();
                    } else {
                        header("location: Pagina3.php?err=4&nomeUtente=$nomeUtente&credito=$credito");
                        die();
                    }
                    break;  
                case 2:
                    //Quaderno - 5 euro
                    $costo=$quantita*5;
                    if(($credito-$costo)>=0) {
                        $credito=$credito-$costo;
                        if($quantita==1) {
                            $riepilogo="<p>Hai acquistato 1 quaderno al costo unitario di 5 euro, TOTALE = $costo</p>";
                        } else {
                            $riepilogo="<p>Hai acquistato $quantita quaderni al costo unitario di 5 euro, TOTALE = $costo</p>";
                        }
                        header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito&riepilogo=$riepilogo");
                        die();
                    } else {
                        header("location: Pagina3.php?err=4&nomeUtente=$nomeUtente&credito=$credito");
                        die();
                    }
                    break;
                case 3:
                    //Zaino - 35 euro
                    $costo=$quantita*35;
                    if(($credito-$costo)>=0) {
                        $credito=$credito-$costo;
                        if($quantita==1) {
                            $riepilogo="<p>Hai acquistato 1 zaino al costo unitario di 35 euro, TOTALE = $costo</p>";
                        } else {
                            $riepilogo="<p>Hai acquistato $quantita zaini al costo unitario di 35 euro, TOTALE = $costo</p>";
                        }
                        header("location: Pagina3.php?nomeUtente=$nomeUtente&credito=$credito&riepilogo=$riepilogo");
                        die();
                    } else {
                        header("location: Pagina3.php?err=4&nomeUtente=$nomeUtente&credito=$credito");
                        die();
                    }
                    break;              
            }
        }
    }
?>