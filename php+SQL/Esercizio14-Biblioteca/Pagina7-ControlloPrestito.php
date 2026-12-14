<!-- 
Cisera Federico 5DIT -05/11/2025
Gestione Biblioteca
Pagina 7 - Controllo Prestito
-->

<?php
    if(!isSet($_REQUEST["email"])) {
        header("location: Pagina1-Login.php?err=2");
        die();
    } 
    $email=$_REQUEST["email"];
    if((!isSet($_REQUEST["prestito"]))) {
        header("location: Pagina6-Prestito.php?err=1&email=$email");
        die();
    }
    $prestito=$_REQUEST["prestito"];
    if(count($prestito)==0) {
        header("location: Pagina6-Prestito.php?err=1&email=$email");
        die();
    }
    require "Funzioni.php";
    
    //Apro il catalogo per prendere gli ISBN
    $f=apriFile("Biblioteca.bib", "r");
    $listaISBN=array();
    while($riga=trim(fgets($f))) {
        $rigaEsplosa=explode("#", $riga);
        if(count($rigaEsplosa)==5) {
            //ISBN,Titolo,Autore,Anno,Disponibile
            $ISBN=$rigaEsplosa[0];
            $listaISBN[]=$ISBN;
        }
    }
    fclose($f);

    //Scrivi nel file email.lib il libro in prestito
    $f=apriFile("$email.lib", "a");
    foreach($prestito as $indice => $valore) {
        $ISBN=$listaISBN[$valore];
        $data=time();
        $testo="$ISBN#$data\n";
        fwrite($f, $testo);
    }
    fclose($f);

    //Riscrivo le righe del file Biblioteca.lib per segnalare che il libro è stato preso in prestito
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
            foreach($prestito as $indice => $valore) {
                if($ISBN==$listaISBN[$valore]) {
                    //Disponibilita = 1 = NON Disponibile
                    $disponibilita=1;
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
		