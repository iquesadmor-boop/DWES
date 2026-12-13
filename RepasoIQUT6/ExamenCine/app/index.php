<?php
    require __DIR__ . "\conexion.php";
    require_once __DIR__ . '\pelicula.php';  
    require_once __DIR__ . '\peliculaDAO.php';  

    $id = $_GET["id"] ?? "";
    $activa = $_GET["activa"] ?? "";
    $action = $_GET["action"] ?? "";

    if($action === "activarDesactivar"){
        if(trim($id) !== "" && trim($activa) !== ""){
            PeliculaDAO::actualizar($id, (bool)$activa);
            header("Location: index.php");
        }
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>ExamenCine</h1>

    <a href="index.php">Inicio</a>
    <a href="peliculasActivas.php">Películas activas</a>
    <a href="reservar.php">Reservar entrada</a>
    <a href="reservas.php">Ver reservas</a>

    <?php
        PeliculaDAO::mostrarTodas();
    ?>
</body>
</html>