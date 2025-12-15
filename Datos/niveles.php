<?php
require_once '../db.php'; 
function crearNivel($pdo, $nombre, $orden) {
$sql = "INSERT INTO niveles (nombre, orden) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$nombre, $orden]);
}


function obtenerNiveles($pdo) {
$sql = "SELECT * FROM niveles ORDER BY orden";
return $pdo->query($sql)->fetchAll();
}


function obtenerNivelPorId($pdo, $id) {
$sql = "SELECT * FROM niveles WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
    return $stmt->fetch();
}


function actualizarNivel($pdo, $id, $nombre, $orden) {
$sql = "UPDATE niveles SET nombre = ?, orden = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$nombre, $orden, $id]);
}

// ELIMINAR NIVEL
function eliminarNivel($pdo, $id) {
$sql = "DELETE FROM niveles WHERE id = ?";
$stmt = $pdo->prepare($sql);
return $stmt->execute([$id]);
}
?>