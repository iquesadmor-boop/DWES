<?php

require __DIR__ . '/../Ejercicio601/Ejercicio601.php';


try{

    $html = "";
    $smtp = $pdo->prepare("SELECT id, nombre FROM productos");
    $smtp->execute();   
    $filas = $smtp->fetchAll();

     $html .= "<table>";
            $html .= "<tr>";
                $html .= "<th>";
                    $html .= "ID";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Nombre";
                $html .= "</th>";
            $html .= "</tr>";
    
    foreach ($filas as $fila) {
       $html .= "<tr>";
                $html .= "<th>";
                    $html .= $fila["id"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "<a href='611.php?action=editar&id=" . $fila["id"] . "'>" . $fila["nombre"] . "</a>";
                $html .= "</th>";
        $html .= "</tr>";
    }
    $html .= "<table>";

    echo $html;

}catch(PDOException $e){

}

?>