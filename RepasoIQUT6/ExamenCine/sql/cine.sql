CREATE DATABASE examen_cine;
USE examen_cine;

CREATE TABLE peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    director VARCHAR(80) NOT NULL,
    genero VARCHAR(40) NOT NULL,
    duracion INT NOT NULL,
    edad_minima INT NOT NULL,
    activa BOOLEAN NOT NULL DEFAULT 1
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(80) NOT NULL,
    pelicula_id INT NOT NULL,
    numero_entradas INT NOT NULL,
    fecha DATE NOT NULL,
    precio_total DECIMAL(7,2) NOT NULL,
    FOREIGN KEY (pelicula_id) REFERENCES peliculas(id)
);

INSERT INTO peliculas
(titulo, director, genero, duracion, edad_minima, activa)
VALUES
('Oppenheimer', 'Christopher Nolan', 'Drama', 180, 16, 1),
('Toy Story', 'John Lasseter', 'Animacion', 81, 0, 1),
('Interstellar', 'Christopher Nolan', 'Ciencia ficcion', 169, 12, 1),
('Saw', 'James Wan', 'Terror', 103, 18, 1),
('Shrek', 'Andrew Adamson', 'Animacion', 90, 0, 1),
('Titanic', 'James Cameron', 'Romance', 195, 12, 1),
('Joker', 'Todd Phillips', 'Drama', 122, 18, 0),
('Avatar', 'James Cameron', 'Ciencia ficcion', 162, 12, 1),
('Coco', 'Lee Unkrich', 'Animacion', 105, 0, 1),
('Gladiator', 'Ridley Scott', 'Accion', 155, 16, 0);

INSERT INTO reservas
(nombre_cliente, pelicula_id, numero_entradas, fecha, precio_total)
VALUES
('Carlos Perez', 1, 2, '2026-12-15', 16.00),
('Laura Gomez', 2, 4, '2026-12-16', 32.00),
('Pedro Ruiz', 3, 1, '2026-12-17', 8.00),
('Ana Lopez', 5, 3, '2026-12-18', 24.00),
('Marta Diaz', 8, 2, '2026-12-19', 16.00),
('Javier Martin', 4, 2, '2026-12-20', 16.00);