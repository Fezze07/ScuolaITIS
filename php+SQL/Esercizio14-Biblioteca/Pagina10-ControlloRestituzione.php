<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 10 - Controllo Restituizione Libri
-->

<?php
    if(!isSet($_REQUEST["email"])) {
        header("location: Pagina1-Login.php?err=2");
        die();
    } 
    $email=$_REQUEST["email"];
    if((!isSet($_REQUEST["restituisci"]))) {
        header("location: Pagina9-Restituzione.php?err=1&email=$email");
        die();
    }
    $restituisci=$_REQUEST["restituisci"];
    if(count($restituisci)==0) {
        header("location: Pagina9-Restituzione.php?err=1&email=$email");
        die();
    }
    require "Funzioni.php";

    //Prendo gli ISBN dei libri da restituire
    $listaISBN=array();
    foreach($restituisci as $indice => $valore) {
        $ISBN=cercaPerTitolo($valore);
        $listaISBN[]=$ISBN;
    }

    //Scrivi nel file email.lib la restituzione
    $f=apriFile("$email.lib", "a");
    foreach($listaISBN as $indice => $valore) {
        $ISBN=$listaISBN[$indice];
        $data=time();
        $testo="$ISBN#$data\n";
        fwrite($f, $testo);
    }
    fclose($f);

    //Riscrivo le righe del file Biblioteca.lib per segnalare che il libro è stato restituito
    $f=apriFile("Biblioteca.bib", "r");
    $catalogo=array();
    while($riga=trim(fgets($f))) {
        $rigaEsplosa=explode("#", $riga);
        if(count($rigaEsplosa)==5) {
            //ISBN,Titolo,Autore,Anno,Disponibile
            $ISBN=$rigaEsplosa[0];
            $titolo=$rigaEsplosa[1];
            $autore=$rigaEsplosa[2];
            $anno=$rigaEsplosa[3];
            $disponibilita=$rigaEsplosa[4];
            //Trova le righe da cambiare
            foreach($listaISBN as $indice => $valore) {
                if($ISBN==$listaISBN[$indice]) {
                    //Disponibilita = 0 = Disponibile
                    $disponibilita=0;
                }
            }
            $testo="$ISBN#$titolo#$autore#$anno#$disponibilita\n";
            $catalogo[]=$testo;
        }
    }
    fclose($f);

    //Riscrivi il File
    $f=apriFile("Biblioteca.bib", "w");
    foreach($catalogo as $indice => $testo) {
        fwrite($f, $testo);
    }
    fclose($f);

    header("location: Pagina5-HomepageClienti.php?email=$email");
    die();
?>
