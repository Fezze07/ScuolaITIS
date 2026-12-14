<?php 
	session_start();
	require_once "Funzioni.php";
	if(!isSet($_SESSION["nomeUtente"])) {
		distruggiSessione("Login.php", 2);
	}
    $lista=$_SESSION["lista"];
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Transazione</title>
	</head>
	<body>
		<h1>Transazione</h1>
		<h2>Il totale è: 
            <?php
                $totale=0;
                foreach($lista as $nome => $prezzo) {
                    $totale+=$prezzo;
                }
                echo "$totale €";
				$_SESSION["lista"]=array();
                stampaScontrino($totale);
            ?>
        </h2>
        <div>
		    <a href="HomepageClienti.php">FAI ALTRI ACQUISTI</a>
        </div>
        <div>
		    <a href="Logout.php">LOGOUT</a>
        </div>
	</body>
</html>