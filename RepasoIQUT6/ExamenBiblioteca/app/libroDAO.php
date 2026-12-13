<?php

    class LibroDAO{

        public static function insertar(string $titulo, string $autor, string $categoria,float $precio, int $prestado, string $editorial){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\libro.php';

            $smtp = $pdo->prepare("INSERT INTO libros (titulo, autor, categoria, precio, prestado, editorial) 
                                VALUES (:titulo, :autor, :categoria, :precio, :prestado, :editorial)");
            $smtp->execute(["titulo" => $titulo, "autor" => $autor, "categoria" => $categoria, "precio" => $precio, "prestado" => $prestado, "editorial" => $editorial]);
            $filas = $smtp->rowCount();
            return "<p>Se ha insertado " . $filas . " libros</p>";
        }


        public static function mostrarTodos(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\libro.php';   
    

            $smtp = $pdo->prepare("SELECT * FROM libros ORDER BY titulo");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Libro::class);
            $smtp->execute();
            $libros = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Autor</th>";
            $html .= "<th>Categoria</th>";
            $html .= "<th>Precio</th>";
            $html .= "</tr>";
            foreach ($libros as $libro) {

                $html .= "<tr>";
                $html .= "<td>" . $libro->getTitulo() . "</td>";
                $html .= "<td>" . $libro->getAutor() . "</td>";
                $html .= "<td>" . $libro->getCategoria() . "</td>";
                $html .= "<td>" . $libro->getPrecio() . "</td>";
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Cambiar Disponibilidad'>
                                <input type='hidden' name='id' value='" . $libro->getId() . "'>";
                                $nuevoEstado = $libro->getPrestado() ? 0 : 1;
                                $html .= "<input type='hidden' name='nuevoEstado' value='" . $nuevoEstado . "'>
                                <input type='hidden' name='action' value='prestar'>
                            </form>
                        </td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }

        public static function mostrarPrestados(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\libro.php';   
    

            $smtp = $pdo->prepare("SELECT * FROM libros WHERE prestado = false ORDER BY titulo");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Libro::class);
            $smtp->execute();
            $libros = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Autor</th>";
            $html .= "<th>Categoria</th>";
            $html .= "<th>Precio</th>";
            $html .= "</tr>";
            foreach ($libros as $libro) {

                $html .= "<tr>";
                $html .= "<td>" . $libro->getTitulo() . "</td>";
                $html .= "<td>" . $libro->getAutor() . "</td>";
                $html .= "<td>" . $libro->getCategoria() . "</td>";
                $html .= "<td>" . $libro->getPrecio() . "</td>";
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Eliminar Libro'>
                                <input type='hidden' name='id' value='" . $libro->getId() . "'>
                                <input type='hidden' name='action' value='eliminar'>
                            </form>
                        </td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }

        public static function borrar(int $id){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\libro.php';

            $smtp = $pdo->prepare("DELETE FROM libros WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            return "<p>Se ha borrado " . $filas . " libro</p>";
        }

        public static function actualizar(int $nuevoEstado, int $id){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\libro.php';

            $smtp = $pdo->prepare("UPDATE libros SET prestado = :prestado WHERE id = :id");
            $smtp->execute(["prestado" => $nuevoEstado,"id" => $id]);
            $filas = $smtp->rowCount();
            return "<p>Se ha actualizado el estado de " . $filas . " libros</p>";
        }
    }

?>