<?php
    require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

    //$id = $_GET["id"];
    $id = 3;
    $id = (int) $id;

    if(!filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])){
        $html = "<h1> Identificador no valido </h1>";
    } else {

        $smtp = $pdo->prepare("SELECT * FROM productos WHERE id = :id");

        $smtp->execute([':id' => $id]);

        if($producto = $smtp->fetchObject()){

            $precioIva = round($producto->precio * 1.21, 2);

            $html = "<h1> Tu producto </h1>";
            $html .= "<p> Ficha #". $producto->id . ": ". $producto->nombre . "</p>";
            $html .= "<p> Categoria: ". $producto->categoria . "</p>";
            $html .= "<p> Precio con IVA (21 %): ". $precioIva . "</p>";
            $html .= "<p> Disponibilidad: ". $producto->stock . " uds." . "</p>";

        } else{
            $html = "<h1> Producto no encontrado </h1>";
        }
        
    }

    echo $html;

?>