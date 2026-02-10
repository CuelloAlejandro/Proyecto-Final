<?php
$servername = "localhost";
$username = "root";       
$password = "colis1234";            
$dbname = "indumentaria_villaa";  

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
}
?>

