<?php

$servername = "localhost";
$username = "cumbreco_certificados";
$password = "CumbreColombia.com";
$database = "cumbreco_certificados";


$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
