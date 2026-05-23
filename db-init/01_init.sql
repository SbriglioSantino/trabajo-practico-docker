CREATE DATABASE IF NOT EXISTS practica_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE practica_db;

CREATE TABLE IF NOT EXISTS alumnos (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nombre   VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    carrera  VARCHAR(150) NOT NULL
);

INSERT INTO alumnos (nombre, apellido, carrera) VALUES
    ('María',     'González',  'Ingeniería en Sistemas'),
    ('Carlos',    'Rodríguez', 'Licenciatura en Informática'),
    ('Lucía',     'Martínez',  'Ingeniería en Redes'),
    ('Tomás',     'López',     'Ingeniería en Sistemas'),
    ('Valentina', 'Pérez',     'Licenciatura en Informática');
