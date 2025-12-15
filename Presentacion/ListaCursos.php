<?php

require_once '../Logica/CursoService.php';
$service = new CursoService();


if (isset($_GET['delete'])) {
    $service->eliminarCurso($_GET['delete']);
    header('Location: ListarCurso.php');
    exit;
}


$cursos = $service->getCursoAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Cursos</title></head>
<body>
<h2>Listado de Cursos</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Nivel</th><th>Horas</th><th>Fecha</th><th>Acciones</th></tr>
<?php foreach ($cursos as $c): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['nombre'] ?></td>
    <td><?= $c['nivel'] ?></td>
    <td><?= $c['horas'] ?></td>
    <td><?= $c['fecha_inicio'] ?></td>
    <td>
        <a href="AgregarCurso.php?id=<?= $c['id'] ?>">Editar</a>
        <a href="ListarCursos.php?delete=<?= $c['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<br>
<a href="index.php">Volver al inicio</a>
</body>
</html>

