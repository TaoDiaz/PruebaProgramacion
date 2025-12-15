


create table niveles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    orden INT NOT NULL,
    UNIQUE (nombre),
    UNIQUE (orden)
);

CREATE TABLE curso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    horas INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    nivel_id INT NOT NULL,
    CONSTRAINT fk_curso_nivel
        FOREIGN KEY (nivel_id)
        REFERENCES niveles(id)
        ON DELETE RESTRICT
);

INSERT INTO niveles (nombre, orden) VALUES
('Basico', 1),
('Intermedio', 2),
('Avanzado', 3);
