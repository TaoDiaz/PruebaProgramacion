<?php

require_once '../logica/CursoService.php';
require_once '../logica/NivelService.php';

$cursoService = new CursoService();
$nivelService = new NivelService();
$niveles = $nivelService->getAll();

$curso = null;
if (isset($_GET['id'])) {
    $curso = $cursoService->getCursoById($_GET['id']);
}

if ($_POST) {
    $cursoService->guardarCurso($_POST);
    header('Location: cursos_listar.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Agregar Curso</title></head>
<body>
<h2><?= $curso ? 'Editar' : 'Agregar' ?> Curso</h2>
<form method="post">
    <input type="hidden" name="id" value="<?= $curso['id'] ?? '' ?>">
    Nombre: <input type="text" name="nombre" value="<?= $curso['nombre'] ?? '' ?>"><br><br>
    Descripción:<br>
    <textarea name="descripcion"><?= $curso['descripcion'] ?? '' ?></textarea><br><br>
    Horas: <input type="number" name="horas" value="<?= $curso['horas'] ?? '' ?>"><br><br>
    Fecha inicio: <input type="date" name="fecha_inicio" value="<?= $curso['fecha_inicio'] ?? '' ?>"><br><br>
    Nivel:
    <select name="nivel_id">
        <?php foreach ($niveles as $n): ?>
            <option value="<?= $n['id'] ?>" <?= (isset($curso['nivel_id']) && $curso['nivel_id'] == $n['id']) ? 'selected' : '' ?>>
                <?= $n['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>
    <button type="submit">Guardar</button>
</form>
<br>
<a href="index.php">Volver al inicio</a>
</body>
</html>
