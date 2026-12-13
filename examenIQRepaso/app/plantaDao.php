<?php


class PlantaDAO{


    public static function insertar(string $nombre, string $pais,string $familia,string $color_flor,int $peligro,string $descubridor){
        require __DIR__ . '../conection.php';
        $smtp = $pdo->prepare("INSERT INTO plantas (nombre, pais, familia, color_flor, peligro, descubridor) 
                                VALUES (:nombre, :pais, :familia, :color_flor, :peligro, :descubridor)");
        $smtp->execute(["nombre" => $nombre, "pais" => $pais, "familia" => $familia, "color_flor" => $color_flor, "peligro" => $peligro , "descubridor" => $descubridor]);
        $filas = $smtp->rowCount();
        return "<p>Se ha añadido " . $filas ." planta a la base de datos</p>";
    }

    public static function borrar(int $id){
        require __DIR__ . '../conection.php';
        $smtp = $pdo->prepare("DELETE FROM plantas WHERE id = :id");
        $smtp->execute(["id" => $id]);
        $filas = $smtp->rowCount();
        return "<p>Se ha eliminado " . $filas ." planta porque se ha extinguido</p>";
    }

    public static function actualizar(bool $peligro, int $id){
        require __DIR__ . '../conection.php';
        if ($peligro) {
            $smtp = $pdo->prepare("UPDATE plantas SET peligro = true WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            return "<p>Se ha actualizado el estado de " . $filas . " planta</p>";
        } else {
            $smtp = $pdo->prepare("UPDATE plantas SET peligro = false WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            return "<p>Se ha actualizado el estado de " . $filas . " planta</p>";
        }
    }

    public static function mostrarInsertarForm(){
        $html = "";
        $html .= "<form method='POST' action=''>";
            $html .= "<label>Nombre</label><input type='text' name='nombre'>" . "<br>";
            $html .= "<label>Pais</label><input type='text' name='pais'>" . "<br>";
            $html .="<label>Familia</label><input type='text' name='familia'>" . "<br>";
            $html .="<label>Color de la flor</label><input type='text' name='color_flor'>" . "<br>";
            $html .="<label>¿Peligro de extincion?</label><input type='checkbox' name='peligro'>" . "<br>";
            $html .="<label>Descubridor</label><input type='text' name='descubridor'>" . "<br>";
            $html .="<input type='submit' value='Insertar'>";
        $html .="</form>";
        echo $html;
    }

    public static function mostrarTodas(){
        require __DIR__ . '../conection.php';
        $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas ORDER BY pais");
        $smtp->setFetchMode(PDO::FETCH_CLASS, Planta::class);
        $smtp->execute();
        $filas = $smtp->fetchAll();
        $html = "";

        $html .= "<table>";
        $html .= "<tr>";
        $html .= "<th>Nombre</th>";
        $html .= "<th>País</th>";
        $html .= "</tr>";
        foreach ($filas as $fila) {

            $html .= "<tr>";
            $html .= "<td>" . $fila->getNombre() . "</td>";
            $html .= "<td>" . $fila->getPais() . "</td>";
            if($fila->getPeligro() == false){
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Actualizar Estado'>
                                <input type='hidden' name='id' value='" . $fila->getId() . "'>
                                <input type='hidden' name='peligro' value='1'>
                                <input type='hidden' name='action' value='actualizar'>
                            </form>
                        </td>";
            } else {
                $html .= "<td>
                            <form method='GET' action=''>
                                <input type='submit' value='Actualizar Estado'>
                                <input type='hidden' name='id' value='" . $fila->getId() . "'>
                                <input type='hidden' name='peligro' value='0'>
                                <input type='hidden' name='action' value='actualizar'>
                            </form>
                        </td>";
            }

            $html .= "</tr>";
        }

        $html .= "</table>";

        $html .= "<form method='GET' action=''>
                    <input type='submit' value='Insertar Plantas'>
                    <input type='hidden' name='plantas' value='insertar'>
                </form>";
        
        echo $html;
    }

    public static function mostrarPeligro(){
        require __DIR__ . '../conection.php';
        require_once __DIR__ . '../planta.php';

        $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas WHERE peligro = true ORDER BY pais");
        $smtp->setFetchMode(PDO::FETCH_CLASS, Planta::class);
        $smtp->execute();
        $filas = $smtp->fetchAll();
        $html = "";

        $html .= "<table>";
        $html .= "<tr>";
        $html .= "<th>Nombre</th>";
        $html .= "<th>País</th>";
        $html .= "</tr>";
        foreach ($filas as $fila) {

            $html .= "<tr>";
            $html .= "<td>" . $fila->getNombre() . "</td>";
            $html .= "<td>" . $fila->getPais() . "</td>";
            $html .= "<td>
                        <form method='GET' action=''>
                            <input type='submit' value='Extinguir'>
                            <input type='hidden' name='id' value='" . $fila->getId() . "'>
                            <input type='hidden' name='plantas' value='peligro'>
                            <input type='hidden' name='action' value='extinguir'>
                        </form>
                    </td>";
            $html .= "</tr>";
        }

        $html .= "</table>";

        echo $html;
    }
  
}

?>