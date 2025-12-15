<?php
require_once '../Logica/db.php'; 

class NivelService {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    
    public function getAll() {
        $sql = "SELECT * FROM niveles ORDER BY orden";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function getById($id) {
        $sql = "SELECT * FROM niveles WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function guardar($data) {

        if (empty($data['nombre'])) {
            throw new Exception("Nombre de nivel requerido");
        }

        if (!isset($data['orden']) || $data['orden'] === '') {
            throw new Exception("Orden requerido");
        }

        // caso de tener que cambiar los datos
        if (isset($data['id'])) {
            $sql = "UPDATE niveles 
                    SET nombre = ?, orden = ?
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['nombre'],
                $data['orden'],
                $data['id']
            ]);
        }

        // caso de tener que crear
        $sql = "INSERT INTO niveles (nombre, orden)
                VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['nombre'],
            $data['orden']
        ]);
    }

    
    public function eliminar($id) {
        $sql = "DELETE FROM niveles WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
