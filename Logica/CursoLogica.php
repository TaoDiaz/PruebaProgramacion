<?php
require_once '../Logica/db.php'; 

class CursoService {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    
    public function getCursoAll() {
        $sql = "SELECT c.*, n.nombre AS nivel
                FROM curso c
                JOIN niveles n ON c.nivel_id = n.id
                ORDER BY n.orden, c.nombre";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function getCursoById($id) {
        $sql = "SELECT * FROM curso WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function guardarCurso($data) {

        if (empty($data['nombre'])) {
            throw new Exception("Nombre del curso requerido");
        }

        if (!isset($data['horas']) || $data['horas'] === '') {
            throw new Exception("Cantidad de horas requerida");
        }

        if (empty($data['fecha_inicio'])) {
            throw new Exception("Fecha de inicio requerida");
        }

        if (empty($data['nivel_id'])) {
            throw new Exception("Nivel requerido");
        }

        // caso de actualizar
        if (isset($data['id'])) {
            $sql = "UPDATE curso
                    SET nombre = ?, descripcion = ?, horas = ?, fecha_inicio = ?, nivel_id = ?
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['nombre'],
                $data['descripcion'] ?? null,
                $data['horas'],
                $data['fecha_inicio'],
                $data['nivel_id'],
                $data['id']
            ]);
        }

        // caso de crear
        $sql = "INSERT INTO curso (nombre, descripcion, horas, fecha_inicio, nivel_id)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['horas'],
            $data['fecha_inicio'],
            $data['nivel_id']
        ]);
    }


    public function eliminarCurso($id) {
        $sql = "DELETE FROM curso WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
