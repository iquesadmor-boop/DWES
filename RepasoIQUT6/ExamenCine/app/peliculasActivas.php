<?php
    require __DIR__ . "\conexion.php";
    require_once __DIR__ . '\pelicula.php';  
    require_once __DIR__ . '\peliculaDAO.php';  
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
        PeliculaDAO::mostrarActivas();
    ?>
</body>
</html>