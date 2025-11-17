<?php
// Datos de tu servidor MySQL
$servername = "localhost";
$username = "root";       
$password = "";           
$dbname = "sistema_login"; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    // Si la conexión falla, detiene la ejecución
    die("Conexión fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>