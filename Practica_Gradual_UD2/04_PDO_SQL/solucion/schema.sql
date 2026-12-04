-- Importar en phpMyAdmin (pestaña Importar) o ejecutar completo en la pestaña SQL.
-- Se puede volver a importar las veces que haga falta: recrea las tablas.
CREATE DATABASE IF NOT EXISTS ud2_practica_libros CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ud2_practica_libros;

DROP TABLE IF EXISTS libro;
DROP TABLE IF EXISTS autor;

CREATE TABLE autor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL
);

CREATE TABLE libro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    anio INT NOT NULL,
    autor_id INT NOT NULL,
    FOREIGN KEY (autor_id) REFERENCES autor(id)
);

INSERT INTO autor (nombre) VALUES
    ('Miguel de Cervantes'),
    ('Gabriel García Márquez'),
    ('Ursula K. Le Guin'),
    ('Autor sin libros');

INSERT INTO libro (titulo, anio, autor_id) VALUES
    ('Don Quijote de la Mancha', 1605, 1),
    ('Cien años de soledad', 1967, 2),
    ('El amor en los tiempos del cólera', 1985, 2),
    ('Los desposeídos', 1974, 3);
