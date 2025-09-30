<?php
require "db.php";

$result = $conn->query("SELECT id_libro, titulo, autor, nombre_archivo, tipo_mime, creado_en FROM libros ORDER BY creado_en DESC");

$libros = [];
while ($row = $result->fetch_assoc()) {
    // Obtener etiquetas asociadas
    $id = $row['id_libro'];
    $tagsResult = $conn->query("SELECT e.nombre FROM etiquetas e 
                                JOIN libro_etiqueta le ON e.id_etiqueta = le.id_etiqueta 
                                WHERE le.id_libro = $id");
    $tags = [];
    while ($tagRow = $tagsResult->fetch_assoc()) {
        $tags[] = $tagRow['nombre'];
    }
    $row['etiquetas'] = $tags;
    $libros[] = $row;
}

header('Content-Type: application/json');
echo json_encode($libros);
