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

$accion = $_GET["plantas"] ?? "";

if ($accion === "peligro") {

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $html = "";

    if ($action === "extinguir" && $id !== "") {
        $smtp = $pdo->prepare("DELETE FROM plantas WHERE id = :id");
        $smtp->execute(["id" => $id]);
        $filas = $smtp->rowCount();
        $html .= "<p>Se ha eliminado " . $filas ." planta porque se ha extinguido</p>";
    }

    $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas WHERE peligro = true ORDER BY pais");
    $smtp->execute();
    $filas = $smtp->fetchAll();



    $html .= "<table>";
    $html .= "<tr>";
    $html .= "<th>Nombre</th>";
    $html .= "<th>País</th>";
    $html .= "</tr>";
    foreach ($filas as $fila) {

        $html .= "<tr>";
        $html .= "<td>" . $fila['nombre'] . "</td>";
        $html .= "<td>" . $fila['pais'] . "</td>";
        $html .= "<td>
                    <form method='GET' action=''>
                        <input type='submit' value='Extinguir'>
                        <input type='hidden' name='id' value='" . $fila["id"] . "'>
                        <input type='hidden' name='plantas' value='peligro'>
                        <input type='hidden' name='action' value='extinguir'>
                    </form>
                </td>";
        $html .= "</tr>";
    }

    $html .= "</table>";
} else {

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $estado = $_GET["peligro"] ?? "";
    $html = "";

    if ($action === "actualizar" && $id !== "" && $estado !== "") {
        if ($estado == "1") {
            $smtp = $pdo->prepare("UPDATE plantas SET peligro = true WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            $html .= "<p>Se ha actualizado el estado de " . $filas . " planta</p>";
        } else {
            $smtp = $pdo->prepare("UPDATE plantas SET peligro = false WHERE id = :id");
            $smtp->execute(["id" => $id]);
            $filas = $smtp->rowCount();
            $html .= "<p>Se ha actualizado el estado de " . $filas . " planta</p>";
        }
    }

    $smtp = $pdo->prepare("SELECT nombre, pais, id, peligro FROM plantas ORDER BY pais");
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
        $html .= "<td>" . $fila['nombre'] . "</td>";
        $html .= "<td>" . $fila['pais'] . "</td>";
        if($fila["peligro"] == false){
            $html .= "<td>
                        <form method='GET' action=''>
                            <input type='submit' value='Actualizar Estado'>
                            <input type='hidden' name='id' value='" . $fila["id"] . "'>
                            <input type='hidden' name='estado' value='1'>
                            <input type='hidden' name='action' value='actualizar'>
                        </form>
                    </td>";
        } else {
            $html .= "<td>
                        <form method='GET' action=''>
                            <input type='submit' value='Actualizar Estado'>
                            <input type='hidden' name='id' value='" . $fila["id"] . "'>
                            <input type='hidden' name='peligro' value='0'>
                            <input type='hidden' name='action' value='actualizar'>
                        </form>
                    </td>";
        }

        $html .= "</tr>";
    }

    $html .= "</table>";
}


echo $html;


?>