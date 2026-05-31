CREATE DATABASE IF NOT EXISTS sisAcademico;
USE sisAcademico;

CREATE TABLE IF NOT EXISTS profesor(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dni CHAR(8) NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    ape_paterno VARCHAR(50) NOT NULL,
    ape_materno VARCHAR(50) NOT NULL,
    especialidad VARCHAR(80) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_profesor_dni CHECK (dni REGEXP '^[0-9]{8}$')
);

CREATE TABLE IF NOT EXISTS estudiante(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dni CHAR(8) NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    ape_paterno VARCHAR(50) NOT NULL,
    ape_materno VARCHAR(50) NOT NULL,
    direccion VARCHAR(120) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    semestre INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_estudiante_dni CHECK (dni REGEXP '^[0-9]{8}$'),
    CONSTRAINT chk_estudiante_telefono CHECK (telefono REGEXP '^[0-9]{6,15}$'),
    CONSTRAINT chk_estudiante_semestre CHECK (semestre BETWEEN 1 AND 10)
);

INSERT INTO profesor
(dni, nombre, ape_paterno, ape_materno, especialidad, correo)
SELECT '78451236', 'Carlos', 'Ramirez', 'Torres', 'Matematica', 'carlos@gmail.com'
WHERE NOT EXISTS (SELECT 1 FROM profesor WHERE dni = '78451236');

INSERT INTO profesor
(dni, nombre, ape_paterno, ape_materno, especialidad, correo)
SELECT '74125896', 'Ana', 'Flores', 'Quispe', 'Programacion', 'ana@gmail.com'
WHERE NOT EXISTS (SELECT 1 FROM profesor WHERE dni = '74125896');

INSERT INTO profesor
(dni, nombre, ape_paterno, ape_materno, especialidad, correo)
SELECT '45213698', 'Luis', 'Gomez', 'Rojas', 'Base de Datos', 'luis@gmail.com'
WHERE NOT EXISTS (SELECT 1 FROM profesor WHERE dni = '45213698');

INSERT INTO estudiante
(dni, nombre, ape_paterno, ape_materno, direccion, telefono, semestre)
SELECT '45781239', 'Carlos', 'Garcia', 'Mendoza', 'Av. Larco 456', '987654321', 1
WHERE NOT EXISTS (SELECT 1 FROM estudiante WHERE dni = '45781239');

INSERT INTO estudiante
(dni, nombre, ape_paterno, ape_materno, direccion, telefono, semestre)
SELECT '72145896', 'Ana', 'Martinez', 'Flores', 'Calle Los Rosales 123', '955123456', 3
WHERE NOT EXISTS (SELECT 1 FROM estudiante WHERE dni = '72145896');

INSERT INTO estudiante
(dni, nombre, ape_paterno, ape_materno, direccion, telefono, semestre)
SELECT '10457893', 'Luis', 'Rodriguez', 'Sanchez', 'Jr. Puno 789', '912345678', 5
WHERE NOT EXISTS (SELECT 1 FROM estudiante WHERE dni = '10457893');

INSERT INTO estudiante
(dni, nombre, ape_paterno, ape_materno, direccion, telefono, semestre)
SELECT '48596123', 'Maria', 'Lopez', 'Quispe', 'Av. Arequipa 2530', '934567891', 2
WHERE NOT EXISTS (SELECT 1 FROM estudiante WHERE dni = '48596123');

INSERT INTO estudiante
(dni, nombre, ape_paterno, ape_materno, direccion, telefono, semestre)
SELECT '70258941', 'Jorge', 'Perez', 'Ramirez', 'Calle Los Alamos 412', '961234567', 8
WHERE NOT EXISTS (SELECT 1 FROM estudiante WHERE dni = '70258941');
