<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Ejercicio 611 - Evaluable </h1>

    <a href="registrar.php">Añadir usuario</a>

    <h1>Mostrar todos los usuarios</h1>

    <?php

        require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

        $html = "";

        try {
            $sql = "SELECT id, nombre, email, contra FROM usuarios";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $filas = $stmt->fetchAll();

            $html .= "<table>";
            $html .= "<tr>";
                $html .= "<th>";
                    $html .= "ID";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Nombre";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Email";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Editar";
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "Acciones";
                $html .= "</th>";
            $html .= "</tr>";
        foreach ($filas as $fila) {
            $html .= "<tr>";
                $html .= "<th>";
                    $html .= $fila["id"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= $fila["nombre"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= $fila["email"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= $fila["contra"];
                $html .= "</th>";

                $html .= "<th>";
                    $html .= "<a href='614.php?action=editar&id=" . $fila["id"] . "'>Editar</a>";
                    $html .= "<a href='614.php?action=borrar&id=" . $fila["id"] . "'>Borrar</a>";
                $html .= "</th>";
            $html .= "</tr>";
        }

        $html .= "</table>";

        echo $html;

        $action = $_GET["action"];
        $id = $_GET["id"];
        $nuevoNombre = $_GET["nuevoNombre"];

        switch($action){
            case "editar":
                if(!empty($nuevoNombre)){
                    $sql = "UPDATE nombre SET nombre = $nuevoNombre WHERE id = $id";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                    break;
                } else {
                    $sql = "UPDATE nombre SET nombre = '' WHERE id = $id";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                    break;
                }

            case "borrar":
                $sql = "DELETE FROM usuarios WHERE id = $id";

                $stmt = $pdo->prepare($sql);
                $stmt->execute();

                break;
        }

        } catch (PDOException $e){
            $errores[] = "Error al guardar en la bd " . $e->getMessage();
        }
    ?>

    <?php
    
        

    ?>
</body>
</html>


<?php





?>