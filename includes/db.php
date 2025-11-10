<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "dms_empresarial";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// Aseguramos el uso de UTF-8
$conn->set_charset("utf8mb4");
?>
