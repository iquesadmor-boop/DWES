<?php
    require __DIR__ . '\conexion.php';
    require __DIR__ . '\videojuego.php';
    require __DIR__ . '\videojuegoDAO.php';

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $disponible = $_GET["disponible"] ?? "";

    if ($action === "dispo" && $id !== "" && $disponible !== "") {
        $estado = ((int)$disponible === 1);
        VideojuegoDAO::actualizar($estado, (int)$id);
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Videojuegos</title>
</head>
<body>
    <h1>Videojuegos</h1>
    <a href="index.php">Inicio</a>
    <a href="disponibles.php">No Disponibles</a>
    <a href="insertar.php">Insertar</a>

    <?php
    VideojuegoDAO::mostrarTodos();
    ?>
</body>
</html>
