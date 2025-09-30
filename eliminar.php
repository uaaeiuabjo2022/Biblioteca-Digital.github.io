<?php
require "db.php";
$id = intval($_GET['id']);

$conn->query("DELETE FROM libros WHERE id_libro = $id");
echo $conn->affected_rows > 0 ? "✅ Libro eliminado" : "❌ Error al eliminar";
