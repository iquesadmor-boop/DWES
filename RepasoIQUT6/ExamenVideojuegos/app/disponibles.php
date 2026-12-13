<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Videojuegos</h1>
    <a href="index.php">Inicio</a>
    <a href="disponibles.php">No Disponibles</a>
    <a href="insertar.php">Insertar</a>
    
    <?php

    require __DIR__ . '\conexion.php';
    require __DIR__ . '\videojuego.php';
    require __DIR__ . '\videojuegoDAO.php';
        
        VideojuegoDAO::mostrarDisponibles();

        $action = $_GET["action"] ?? "";
        $id = $_GET["id"] ?? "";

        if($action === "eliminar" && $id !== ""){
            VideojuegoDAO::borrar($id);
            VideojuegoDAO::mostrarDisponibles();
            header("Location: disponibles.php");
        }
    ?>
</body>
</html>