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
  
}

?>