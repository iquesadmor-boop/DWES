<?php
    try {
        require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

        // $categoria = trim($_GET["cat"]) ?? "";
        $categoria = "Periféricos";

        $smtp = $pdo->prepare("SELECT nombre, precio, stock FROM productos
            WHERE categoria = ?");

        $smtp->execute([$categoria]);

        $productos = $smtp->fetchAll();

        $html = "";
    if(count($productos) > 0){
        $html .= "<table>";
            $html .= "<tr>";
                $html .= "<th>";
                    $html .= "Producto";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Precio";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Stock";
                $html .= "</th>";
            $html .= "</tr>";

            foreach ($productos as $producto) {
            $html .= "<tr>";
                $html .= "<th>";
                    $html .= $producto["nombre"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= $producto["precio"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= $producto["stock"];
                $html .= "</th>";
            $html .= "</tr>";
            }
        $html .= "</table>";
    } else {
        $html .= "<p>No hay productos de esa categoria</p>";
    }

    echo $html;
    } catch (Throwable $e){
        header("Location: error.html");
        exit;
    }
    
    


?>