<?php
$host = "localhost";
$user = "root";      // usuario por defecto en XAMPP
$pass = "";          // contraseña vacía en XAMPP
$db   = "colegio";   // 👈 crea antes esta base de datos en phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
