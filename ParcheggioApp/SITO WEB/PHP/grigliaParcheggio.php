<?php
include "connessione.php";

date_default_timezone_set("Europe/Rome"); 
$oraInizio = $_GET['oraInizio'] ?? date('H:i');
$oraFine = $_GET['oraFine'] ?? date('H:i', strtotime('+1 hour'));
$dataOggi = date('Y-m-d');
$dataArrivo = $dataOggi;
$oraArrivo = $oraInizio;
$dataPartenza = $dataOggi;
$oraPartenza = $oraFine;

$occupati = getPostiOccupati($conn, $dataArrivo, $oraArrivo, $dataPartenza, $oraPartenza);
echo "<div class='griglia-parcheggio'>";
$numeroPosto = 1;
for ($i = 1; $i <= 5; $i++) {
  for ($j = 1; $j <= 5; $j++) {
    $pos = ($i).",".($j);
    if (in_array($pos, $occupati)) {
      $n = (($i * 5 + $j) % 5) + 1;
      echo "<div class='posto' data-numero='$numeroPosto'>
              <img src='IMMAGINI/parcheggio_occupato$n.png' alt='Occupato'>
            </div>";
    } else {
      echo "<div class='posto' data-numero='$numeroPosto'>
              <img src='IMMAGINI/parcheggio_vuoto.png' alt='Libero'>
            </div>";
    }
    $numeroPosto++;
  }
}
echo "</div>";


function getPostiOccupati($conn, $dataArrivo, $oraArrivo, $dataPartenza, $oraPartenza) {
  $occupati = [];
  $query = "SELECT xPosto, yPosto FROM prenotazioni WHERE NOT (
    data_partenza < '$dataArrivo' OR (data_partenza = '$dataArrivo' AND ora_partenza <= '$oraArrivo')
    OR
    data_arrivo > '$dataPartenza' OR (data_arrivo = '$dataPartenza' AND ora_arrivo >= '$oraPartenza')
    )";
  $result = $conn->query($query);
  if (!$result) {
    echo "Errore query: " . $conn->error;
    return [];
  }
  while ($row = $result->fetch_assoc()) {
    $occupati[] = $row['xPosto'] . "," . $row['yPosto'];
  }
  return $occupati;
}
?>
