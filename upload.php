<?php
require "db.php";

// Comprobamos que venga el archivo
if (!isset($_FILES['archivo'])) {
    die("No se recibió archivo");
}

$titulo = $_POST['titulo'] ?? 'Sin título';
$autor = $_POST['autor'] ?? 'Desconocido';
$tags = $_POST['tags'] ?? '';

$archivoNombre = $_FILES['archivo']['name'];
$archivoTipo = $_FILES['archivo']['type'];
$archivoTmp = $_FILES['archivo']['tmp_name'];

// Convertimos el archivo a binario para guardarlo en BLOB
$archivoContenido = addslashes(file_get_contents($archivoTmp));

$sql = "INSERT INTO libros (titulo, autor, archivo, nombre_archivo, tipo_mime)
        VALUES ('$titulo', '$autor', '$archivoContenido', '$archivoNombre', '$archivoTipo')";

if ($conn->query($sql)) {
    $id_libro = $conn->insert_id;

    // Guardar etiquetas
    if (!empty($tags)) {
        $lista = array_map('trim', explode(',', $tags));
        foreach ($lista as $tag) {
            if ($tag === '') continue;
            // Verificar si ya existe la etiqueta
            $res = $conn->query("SELECT id_etiqueta FROM etiquetas WHERE nombre='$tag'");
            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                $id_tag = $row['id_etiqueta'];
            } else {
                $conn->query("INSERT INTO etiquetas(nombre) VALUES('$tag')");
                $id_tag = $conn->insert_id;
            }
            $conn->query("INSERT INTO libro_etiqueta(id_libro, id_etiqueta) VALUES($id_libro, $id_tag)");
        }
    }

    echo "✅ Libro subido correctamente";
} else {
    echo "❌ Error al subir: " . $conn->error;
}
