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

    if ($action === "extinguir" && $id !== "") {
        $html .= PlantaDAO::borrar($id);
    }

    $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas WHERE peligro = true ORDER BY pais");
    $smtp->setFetchMode(PDO::FETCH_CLASS, Planta::class);
    $smtp->execute();
    $filas = $smtp->fetchAll();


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
} else if($accion === "insertar"){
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

    $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas ORDER BY pais");
    $smtp->setFetchMode(PDO::FETCH_CLASS, Planta::class);
    $smtp->execute();
    $filas = $smtp->fetchAll();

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

    $html .= "<button><a href='?plantas=insertar'>Insertar planta</a></button>";
}


echo $html;


?>