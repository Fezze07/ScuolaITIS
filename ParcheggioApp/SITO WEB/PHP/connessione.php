<?php
$ambiente = "locale";

if ($ambiente === "locale") {
  // Connessione Aiven Database Offline
  $host = "-";
  $database = "-";
  $username = "-";
  $password = "-";
  $port = 11022;
  $percorsoCertificato = "-";
  $conn = mysqli_init();
  mysqli_ssl_set($conn, NULL, NULL, $percorsoCertificato, NULL, NULL);
  mysqli_real_connect($conn, $host, $username, $password, $database, $port, NULL, MYSQLI_CLIENT_SSL);
  if (mysqli_connect_errno()) {
    die("Connessione Aiven fallita: " . mysqli_connect_error());
  }

} else {
  // Connessione InfinityFree Database Online
  $host = "-";
  $database = "-";
  $username = "-";
  $password = "-";
  $conn = new mysqli($host, $username, $password, $database);
  if ($conn->connect_error) {
    die("Connessione InfinityFree fallita: " . $conn->connect_error);
  }
}
?>