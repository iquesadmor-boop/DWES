<?php

    require __DIR__ . "\conexion.php";
    require_once __DIR__ . '\reserva.php';  
    require_once __DIR__ . '\peliculaDAO.php';  
class ReservaDAO{

    public static function insertar(string $nombreCliente, int $peliculaId, int $numeroEntradas, string $fecha){

        $smtp = $pdo->prepare("INSERT INTO reservas (nombre_cilente, pelicula_id, numero_entradas, fecha) 
                                VALUES (:nombre_cilente, :pelicula_id, :numero_entradas, :fecha)");
        $smtp->execute(["nombre_cilente" => $nombreCliente, "pelicula_id" => $peliculaId, "numero_entradas" => $numeroEntradas, "fecha" => $fecha]);
        $filas = $smtp->rowCount();
        return "<p>Se ha añadido " . $filas ." resrvas a la base de datos</p>";
    }

    public static function borrar(int $id){

        $smtp = $pdo->prepare("DELETE FROM reservas WHERE id = :id");
        $smtp->execute(["id" => $id]);
        $filas = $smtp->rowCount();
        return "<p>Se ha eliminado " . $filas ." reservas</p>";
    }

    public static function mostrarReservas(){

            $smtp = $pdo->prepare("SELECT * FROM reservas");
            $smtp->setFetchMode(PDO::FETCH_CLASS, Reserva::class);
            $smtp->execute();
            $reservas = $smtp->fetchAll();

            $html = "";
            $html .= "<table>";
            $html .= "<tr>";
            $html .= "<th>Cliente</th>";
            $html .= "<th>Pelicula</th>";
            $html .= "<th>Numero Entradas</th>";
            $html .= "<th>Fecha</th>";
            $html .= "<th>Precio Total</th>";
            $html .= "</tr>";
            foreach ($reservas as $reserva) {

                $html .= "<tr>";
                $html .= "<td>" . $reserva->getNombreCliente() . "</td>";
                $html .= "<td>" . PeliculaDAO::getPeliId($reserva->getPeliculaId()) . "</td>";
                $html .= "<td>" . $reserva->getNumeroEntradas() . "</td>";
                $html .= "<td>" . $reserva->getFecha() . "</td>";
                $html .= "<td>" . $reserva->getPrecioTotal() . "</td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            echo $html;
        }
}

?>