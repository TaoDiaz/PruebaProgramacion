
<?php

require_once '../Logica/NivelLogica.php';
$service = new NivelService();

if (isset($_GET['delete'])) {
    $service->Eliminar($_GET['delete']);
    header('Location: ListarNiveles.php');
    exit;
}

$niveles = $service->getAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Niveles</title></head>
<body>
<h2>Listado de Niveles</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Orden</th><th>Acciones</th></tr>
<?php foreach ($niveles as $n): ?>
<tr>
    <td><?= $n['id'] ?></td>
    <td><?= $n['nombre'] ?></td>
    <td><?= $n['orden'] ?></td>
    <td>
        <a href="EditarNivel.php?id=<?= $n['id'] ?>">Editar</a>
        <a href="EliminarNivel.php?delete=<?= $n['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<br>
<a href="index.php">Volver al inicio</a>
</body>
</html>


