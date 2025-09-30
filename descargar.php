<?php
require "db.php";

if (!isset($_GET['id'])) {
    http_response_code(400);
    exit("Falta el ID.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT titulo, archivo, nombre_archivo, tipo_mime FROM libros WHERE id_libro = $id");

if ($result->num_rows == 0) {
    http_response_code(404);
    exit("Libro no encontrado");
}

$row = $result->fetch_assoc();

// 👇 Cambia "attachment" por "inline"
header("Content-Type: " . $row['tipo_mime']);
header("Content-Disposition: inline; filename=\"" . $row['nombre_archivo'] . "\"");
echo $row['archivo'];
