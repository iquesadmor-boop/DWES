<?php  
    require __DIR__ . '\conexion.php';
    require __DIR__ . '\libro.php';
    require __DIR__ . '\libroDAO.php';

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";
    $nuevoEstado = $_GET["nuevoEstado"] ?? "";


    if($action === "prestar" && $id !== "" && $nuevoEstado !== ""){
        LibroDAO::actualizar($nuevoEstado, $id);
        header("Location: index.php");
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
    
    <h1>Libros</h1>

    <a href="index.php">Inicio</a>
    <a href="prestados.php">Prestados</a>
    <a href="insertar.php">Insertar</a>

    <?php
        
        LibroDAO::mostrarTodos();

    ?>

</body>
</html>