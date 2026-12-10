SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS inscripciones CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inscripciones;

CREATE TABLE curso (
    id_curso        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre          VARCHAR(100) NOT NULL,
    descripcion     TEXT         NOT NULL,
    categoria       VARCHAR(20)  NOT NULL,
    instructor      VARCHAR(100) NOT NULL,
    duracion_horas  SMALLINT UNSIGNED NOT NULL,
    plazas          SMALLINT UNSIGNED NOT NULL,
    fecha_inicio    DATE         NOT NULL,
    PRIMARY KEY (id_curso),
    CONSTRAINT uq_curso_nombre UNIQUE (nombre),
    CONSTRAINT ck_curso_categoria
        CHECK (categoria IN ('programacion', 'bases_datos', 'redes', 'ciberseguridad', 'diseno')),
    CONSTRAINT ck_curso_duracion CHECK (duracion_horas > 0),
    CONSTRAINT ck_curso_plazas   CHECK (plazas > 0)
) ENGINE = InnoDB;


CREATE TABLE usuario (
    id_usuario  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    contrasena  VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuario_email UNIQUE (email)
) ENGINE = InnoDB;


CREATE TABLE inscripcion (
    id_inscripcion     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    fecha_inscripcion  DATE         NOT NULL,
    fecha_finalizacion DATE         NOT NULL,
    estado             VARCHAR(20)  NOT NULL DEFAULT 'activa',
    id_curso           INT UNSIGNED NOT NULL,
    id_usuario         INT UNSIGNED NOT NULL,
    PRIMARY KEY (id_inscripcion),
    CONSTRAINT ck_inscripcion_estado
        CHECK (estado IN ('activa', 'completada', 'cancelada')),
    CONSTRAINT ck_inscripcion_fechas
        CHECK (fecha_finalizacion >= fecha_inscripcion),
    CONSTRAINT fk_inscripcion_curso
        FOREIGN KEY (id_curso) REFERENCES curso (id_curso)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_inscripcion_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB;



INSERT INTO curso (nombre, descripcion, categoria, instructor, duracion_horas, plazas, fecha_inicio) VALUES
('Introducción a PHP 8',
 'Sintaxis del lenguaje, formularios, cookies y sesiones.',
 'programacion', 'Laura Gómez', 40, 20, '2027-01-12'),
('Programación orientada a objetos con PHP',
 'Clases, herencia, interfaces, enumerados y patrones de diseño.',
 'programacion', 'Pablo Ortega', 60, 15, '2027-01-19'),
('Python para ciencia de datos',
 'Análisis de datos con Python, pandas y visualización.',
 'programacion', 'Marta Sanz', 50, 25, '2027-02-02'),
('Diseño de bases de datos relacionales',
 'Modelo entidad-relación, normalización y claves foráneas.',
 'bases_datos', 'Rubén Castillo', 30, 3, '2027-01-26'),
('SQL avanzado y optimización',
 'Consultas complejas, índices, transacciones y rendimiento.',
 'bases_datos', 'Inés Herrera', 45, 12, '2027-02-09'),
('Administración de redes Linux',
 'Configuración de servicios de red, firewall y monitorización.',
 'redes', 'Sergio Molina', 55, 10, '2027-02-16'),
('Ciberseguridad para desarrolladores',
 'Inyección SQL, XSS, gestión segura de contraseñas y buenas prácticas.',
 'ciberseguridad', 'Nuria Vega', 35, 4, '2027-02-23'),
('Diseño de interfaces con Bootstrap',
 'Maquetación responsive, componentes y accesibilidad básica.',
 'diseno', 'Alberto Prieto', 35, 18, '2027-03-02');

INSERT INTO usuario (nombre, email, contrasena) VALUES
('Ana López',       'ana.lopez@example.com',       SHA2('clave-ana', 256)),
('Carlos Martín',   'carlos.martin@example.com',   SHA2('clave-carlos', 256)),
('María Ruiz',      'maria.ruiz@example.com',      SHA2('clave-maria', 256)),
('David Torres',    'david.torres@example.com',    SHA2('clave-david', 256)),
('Lucía Fernández', 'lucia.fernandez@example.com', SHA2('clave-lucia', 256)),
('Javier Moreno',   'javier.moreno@example.com',   SHA2('clave-javier', 256)),
('Elena Navarro',   'elena.navarro@example.com',   SHA2('clave-elena', 256));

INSERT INTO inscripcion (fecha_inscripcion, fecha_finalizacion, estado, id_curso, id_usuario) VALUES
('2026-10-05', '2026-11-20', 'completada', 1, 1),
('2026-11-10', '2027-02-15', 'activa',     1, 3),
('2026-10-20', '2026-12-01', 'cancelada',  1, 5),
('2026-11-18', '2027-03-01', 'activa',     2, 2),
('2026-09-30', '2026-11-30', 'completada', 2, 4),
('2026-11-25', '2027-02-20', 'activa',     3, 6),
('2026-10-02', '2026-11-15', 'cancelada',  3, 7),
('2026-11-28', '2027-01-30', 'activa',     4, 1),
('2026-11-29', '2027-01-30', 'activa',     4, 2),
('2026-12-01', '2027-01-30', 'activa',     4, 3),
('2026-10-12', '2026-11-28', 'completada', 5, 5),
('2026-11-05', '2027-01-25', 'activa',     6, 6),
('2026-12-02', '2027-02-10', 'activa',     7, 1),
('2026-12-02', '2027-02-10', 'activa',     7, 4),
('2026-12-03', '2027-02-10', 'activa',     7, 5),
('2026-11-20', '2027-01-15', 'activa',     8, 7),
('2026-10-15', '2026-11-30', 'cancelada',  8, 2);