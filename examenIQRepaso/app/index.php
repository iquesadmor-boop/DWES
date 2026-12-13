<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Plantas</h1>

    <a href="index.php">Todas</a> |
    <a href="?plantas=peligro">En peligro</a> <br><br>

</body>

</html>

<?php

require __DIR__ . '../conection.php';
require __DIR__ . '../planta.php';
require __DIR__ . '../plantaDao.php';

$accion = $_GET["plantas"] ?? "";

if ($accion === "peligro") {

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $html = "";
    
    PlantaDAO::mostrarPeligro();
    if ($action === "extinguir" && $id !== "") {
        $html .= PlantaDAO::borrar($id);
    }

    
} else if($accion === "insertar"){
    
    PlantaDAO::mostrarInsertarForm();

    $action = $_POST["action"] ?? "";
    $nombre = $_POST["nombre"] ?? "";
    $pais = $_POST["pais"] ?? "";
    $familia = $_POST["familia"] ?? "";
    $color_flor = $_POST["color_flor"] ?? "";
    $peligro = $_POST["peligro"] ?? "";
    $descubridor = $_POST["descubridor"] ?? "";

    if ($_SERVER["REQUEST_METHOD"] === "POST" && $descubridor !== "" && $nombre !== "" && $pais !== "" && $familia !== "" && $color_flor !== "") {
        if($peligro == "on"){
            $html .= PlantaDAO::insertar($nombre, $pais, $familia, $color_flor, 1, $descubridor);
        } else {
            $html .= PlantaDAO::insertar($nombre, $pais, $familia, $color_flor, 0, $descubridor);
        }
    }

} else {

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $peligro = $_GET["peligro"] ?? "";
    $html = "";

    if ($action === "actualizar" && $id !== "" && $peligro !== "") {
        $html .= PlantaDAO::actualizar($peligro, $id);
    }

    PlantaDAO::mostrarTodas();
}




?>