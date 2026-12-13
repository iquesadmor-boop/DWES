<?php

class PeliculaDAO{

        public static function getPeliId(int $id){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\pelicula.php'; 

            $smtp = $pdo->prepare("SELECT * FROM peliculas WHERE id = :id");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Pelicula::class);
            $smtp->execute(["id" => $id]);
            $pelicula = $smtp->fetchAll();
            return $pelicula->getTitulo();
        }

        public static function getPelisTitulo(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\pelicula.php'; 

            $smtp = $pdo->prepare("SELECT * FROM peliculas");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Pelicula::class);
            $smtp->execute();
            $peliculas = $smtp->fetchAll();

            $html = "<select name='selector'>";
            foreach ($peliculas as $pelicula){
                $html .= "<option value=" . $pelicula->getId() . ">" . $pelicula->getTitulo() . "</option>";
            }
            $html .= "</select>";

            $html .= "<br><br>";
            echo $html;
        }

        public static function mostrarTodas(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\pelicula.php'; 

            $smtp = $pdo->prepare("SELECT * FROM peliculas ORDER BY titulo");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Pelicula::class);
            $smtp->execute();
            $peliculas = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Director</th>";
            $html .= "<th>Género</th>";
            $html .= "<th>Duración (Minutos) </th>";
            $html .= "</tr>";
            foreach ($peliculas as $pelicula) {

                $html .= "<tr>";
                $html .= "<td>" . $pelicula->getTitulo() . "</td>";
                $html .= "<td>" . $pelicula->getDirector() . "</td>";
                $html .= "<td>" . $pelicula->getGenero() . "</td>";
                $html .= "<td>" . $pelicula->getDuracion() . "</td>";
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Activar/Desactivar'>
                                <input type='hidden' name='id' value='" . $pelicula->getId() . "'>";
                                $nuevoEstado = $pelicula->getActiva() ? 0 : 1;

                                $html .= "<input type='hidden' name='activa' value='" . $nuevoEstado . "'>";
                                $html .= "<input type='hidden' name='action' value='activarDesactivar'>
                            </form>
                        </td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }
        
        

        public static function mostrarActivas(){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\pelicula.php'; 

            $smtp = $pdo->prepare("SELECT * FROM peliculas WHERE activa = true ORDER BY titulo");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Pelicula::class);
            $smtp->execute();
            $peliculas = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Titulo</th>";
            $html .= "<th>Director</th>";
            $html .= "<th>Género</th>";
            $html .= "<th>Duración (Minutos) </th>";
            $html .= "</tr>";
            
            foreach ($peliculas as $pelicula) {

                $html .= "<tr>";
                $html .= "<td>" . $pelicula->getTitulo() . "</td>";
                $html .= "<td>" . $pelicula->getDirector() . "</td>";
                $html .= "<td>" . $pelicula->getGenero() . "</td>";
                $html .= "<td>" . $pelicula->getDuracion() . "</td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }

        public static function actualizar(int $id, bool $nuevoEstado){
            require __DIR__ . "\conexion.php";
            require_once __DIR__ . '\pelicula.php'; 

            $nuevoEstado = (int)$nuevoEstado;

            $smtp = $pdo->prepare("UPDATE peliculas SET activa = :activa WHERE id = :id");
            $smtp->execute(["activa" => $nuevoEstado, "id" => $id]);
            $filas = $smtp->rowCount();
        }
    }


?>