<?php
$host = "localhost";
$user = "root";    // usuario de phpMyAdmin
$pass = "";        // contraseña (en XAMPP suele ir vacía)
$db   = "biblioteca_digital";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>
