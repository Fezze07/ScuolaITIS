<?php
	$host="172.16.16.5";
	$userDB="federico.cisera";
	$passwordDB="bzPOmz0GBJ6u";
	$db="federicocisera_db";
	$conn = new mysqli($host, $userDB, $passwordDB, $db);
	$q="SELECT * FROM Libri;";
	
	//query è di classe mysqli e restituisce un oggetto di classe mysqlres
	$res=$conn->query($q);
	
	echo "<table style='border-collapse: collapse'>";
	
	echo "<tr><td style='border: 1px solid'>N°</td><td style='border: 1px solid'>Nome</td><td style='border: 1px solid'>Genere</td></tr>";
	
	//restituisce un array associativo di cui le chivavi sono i nomi delle colonne;
	while($riga=$res->fetch_assoc()) {
		echo "<tr>";
			foreach($riga as $colonna => $valore) {
				echo "<td style='border: 1px solid'>$valore</td>";
			}
		echo "</tr>";        
	}
	echo "</table>";
?>