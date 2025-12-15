<?php
require_once '../db.php'; 
function crearCurso($pdo, $nombre, $descripcion, $horas, $fecha_inicio, $nivel_id) {
$sql = "INSERT INTO curso (nombre, descripcion, horas, fecha_inicio, nivel_id) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$nombre, $descripcion, $horas, $fecha_inicio, $nivel_id]);
}


function obtenerCursos($pdo) {
$sql = "SELECT c.*, n.nombre AS nivel
FROM curso c
JOIN niveles n ON c.nivel_id = n.id
ORDER BY n.orden, c.nombre";
return $pdo->query($sql)->fetchAll();
}


function obtenerCursoPorId($pdo, $id) {
$sql = "SELECT * FROM curso WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
return $stmt->fetch();
}


function actualizarCurso($pdo, $id, $nombre, $descripcion, $horas, $fecha_inicio, $nivel_id) {
$sql = "UPDATE curso
SET nombre = ?, descripcion = ?, horas = ?, fecha_inicio = ?, nivel_id = ?
WHERE id = ?";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$nombre, $descripcion, $horas, $fecha_inicio, $nivel_id, $id]);
}


function eliminarCurso($pdo, $id) {
$sql = "DELETE FROM curso WHERE id = ?";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$id]);
}
?>