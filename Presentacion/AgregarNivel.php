<?php

require_once '../Logica/NivelLogica.php';
$service = new NivelService();

$nivel = null;
if (isset($_GET['id'])) {
    $nivel = $service->getById($_GET['id']);
}

if ($_POST) {
    $service->Guardar($_POST);
    header('Location: AgregarNivel.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Agregar Nivel</title></head>
<body>
<h2><?= $nivel ? 'Editar' : 'Agregar' ?> Nivel</h2>
<form method="post">
    <input type="hidden" name="id" value="<?= $nivel['id'] ?? '' ?>">
    Nombre: <input type="text" name="nombre" value="<?= $nivel['nombre'] ?? '' ?>"><br><br>
    Orden: <input type="number" name="orden" value="<?= $nivel['orden'] ?? '' ?>"><br><br>
    <button type="submit">Guardar</button>
</form>
<br>
<a href="index.php">Volver al inicio</a>
</body>
</html>
