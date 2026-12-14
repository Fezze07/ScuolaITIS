<!-- Cisera Federico 5DIT - 08/10/2025
Pagina 8 - Pagina Finale Vincitori  -->

<!DOCTYPE html>
<html>
    <head>
        <title>Pagina Vincitori</title>
    </head>
    
    <body>
        <?php
            if(!isSet($_REQUEST["vincitore"])) {
                header("location: Pagina1.php?err=2");
                die();
            } else {
                $vincitore=$_REQUEST["vincitore"];
                $perdente=$_REQUEST["perdente"];
                $numPartita=$_REQUEST["numPartita"];
                echo "<h1>Ha vinto $vincitore dopo $numPartita partite!</h1>";
                echo "<h3>Spiaze per $perdente... </h3>";
            }
        ?>
    </body>
</html>