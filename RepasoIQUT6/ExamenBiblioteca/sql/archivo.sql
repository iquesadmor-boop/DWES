
CREATE DATABASE examen_biblioteca;
USE examen_biblioteca;

CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(80),
    autor VARCHAR(60),
    categoria VARCHAR(40),
    precio DECIMAL(6,2),
    prestado BOOLEAN,
    editorial VARCHAR(60)
);

INSERT INTO libros
(titulo, autor, categoria, precio, prestado, editorial)
VALUES
('El Quijote', 'Miguel de Cervantes', 'Clasico', 18.50, 0, 'Anaya'),
('La sombra del viento', 'Carlos Ruiz Zafon', 'Misterio', 21.99, 1, 'Planeta'),
('1984', 'George Orwell', 'Ciencia ficcion', 16.50, 0, 'Debolsillo'),
('Harry Potter', 'J.K. Rowling', 'Fantasia', 25.99, 1, 'Salamandra'),
('Dracula', 'Bram Stoker', 'Terror', 14.99, 0, 'Alianza'),
('El Hobbit', 'J.R.R. Tolkien', 'Fantasia', 19.99, 0, 'Minotauro'),
('Los juegos del hambre', 'Suzanne Collins', 'Aventura', 17.50, 1, 'Molino'),
('It', 'Stephen King', 'Terror', 29.99, 1, 'Debolsillo'),
('Orgullo y prejuicio', 'Jane Austen', 'Romance', 15.99, 0, 'Alba'),
('Dune', 'Frank Herbert', 'Ciencia ficcion', 23.50, 1, 'Nova'),
('El codigo Da Vinci', 'Dan Brown', 'Misterio', 20.00, 0, 'Planeta'),
('La historia interminable', 'Michael Ende', 'Fantasia', 18.99, 0, 'Alfaguara');
