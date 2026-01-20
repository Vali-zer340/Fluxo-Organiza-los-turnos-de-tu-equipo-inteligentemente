<?php
$host = "localhost";
$user = "root";
$pass = "Valiant_123";
$db   = "fluxo_db";
$port = 3309;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

?>
