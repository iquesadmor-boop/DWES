<?php

    class VideojuegoDAO{

        public static function insertar(string $titulo, string $plataforma, string $genero,float $precio, int $disponible, string $desarrollador){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\videojuego.php';

            $smtp = $pdo->prepare("INSERT INTO videojuegos (titulo, plataforma, genero, precio, disponible, desarrollador) 
                                VALUES (:titulo, :plataforma, :genero, :precio, :desarrollador)");
            $smtp->execute(["titulo" => $titulo, "plataforma" => $plataforma, "genero" => $genero, "precio" => $precio, "desarrollador" => $desarrollador]);
            $filas = $smtp->rowCount();
            return "<p>Se ha insertado " . $filas . " videojuego</p>";
        }

        public static function borrar(int $id){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\videojuego.php';

            $smtp = $pdo->prepare("DELETE FROM videojuegos WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            return "<p>Se ha borrado " . $filas . " videojuego</p>";

        }

        public static function mostrarTodos(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\videojuego.php';   
    

            $smtp = $pdo->prepare("SELECT * FROM videojuegos ORDER BY titulo");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Videojuego::class);
            $smtp->execute();
            $videojuegos = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Plataforma</th>";
            $html .= "<th>Género</th>";
            $html .= "<th>Precio</th>";
            $html .= "</tr>";
            foreach ($videojuegos as $videojuego) {

                $html .= "<tr>";
                $html .= "<td>" . $videojuego->getTitulo() . "</td>";
                $html .= "<td>" . $videojuego->getPlataforma() . "</td>";
                $html .= "<td>" . $videojuego->getGenero() . "</td>";
                $html .= "<td>" . $videojuego->getPrecio() . "</td>";
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Cambiar Disponibilidad'>
                                <input type='hidden' name='id' value='" . $videojuego->getId() . "'>";
                                $nuevoEstado = $videojuego->getDisponible() ? 0 : 1;

                                $html .= "<input type='hidden' name='disponible' value='" . $nuevoEstado . "'>";
                                $html .= "<input type='hidden' name='action' value='dispo'>
                            </form>
                        </td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }

        public static function mostrarDisponibles(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\videojuego.php';   
    

            $smtp = $pdo->prepare("SELECT * FROM videojuegos WHERE disponible = false");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Videojuego::class);
            $smtp->execute();
            $videojuegos = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Plataforma</th>";
            $html .= "<th>Género</th>";
            $html .= "<th>Precio</th>";
            $html .= "</tr>";
            
            foreach ($videojuegos as $videojuego) {

                $html .= "<tr>";
                $html .= "<td>" . $videojuego->getTitulo() . "</td>";
                $html .= "<td>" . $videojuego->getPlataforma() . "</td>";
                $html .= "<td>" . $videojuego->getGenero() . "</td>";
                $html .= "<td>" . $videojuego->getPrecio() . "</td>";

                $nuevoEstado = $videojuego->getDisponible() ? 0 : 1;

                $html .= "<td>
                    <form method='GET' action=''>
                        <input type='submit' value='Cambiar Disponibilidad'>
                        <input type='hidden' name='id' value='" . $videojuego->getId() . "'>
                        <input type='hidden' name='disponible' value='" . $nuevoEstado . "'>
                        <input type='hidden' name='action' value='dispo'>
                    </form>
                </td>";

                $html .= "</tr>";
            }


            $html .= "</table>";

            echo $html;
        }

        public static function actualizar(bool $disponible, int $id){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\videojuego.php';

            if ($disponible) {
                $smtp = $pdo->prepare("UPDATE videojuegos SET disponible = 1 WHERE id = :id");
                $smtp->execute(["id" => $id]);
                $filas = $smtp->rowCount();
                return "<p>Se ha actualizado el estado de " . $filas . " videojuego</p>";
            } else {
                $smtp = $pdo->prepare("UPDATE videojuegos SET disponible = 0 WHERE id = :id");
                $smtp->execute(["id" => $id]);
                $filas = $smtp->rowCount();
                return "<p>Se ha actualizado el estado de " . $filas . " videojuego</p>";
            }
        }
    }

?>