<?php

$host = "aj62ohn5n1.zoneaj.mysql-aruba.it";
$utente = "Sql1980447";
$password = "Ae19092020?";
$dbname = "Sql1980447_1";

try {
    $conn = new mysqli($host, $utente, $password, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    
   exit("Errore di connessione al server");
}

?>
