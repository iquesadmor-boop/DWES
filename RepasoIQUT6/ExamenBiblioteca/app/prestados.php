<?php  
    require __DIR__ . '\conexion.php';
    require __DIR__ . '\libro.php';
    require __DIR__ . '\libroDAO.php';

    $action = $_GET["action"] ?? "";
    $id = $_GET["id"] ?? "";


    if($action === "eliminar" && $id !== ""){
        LibroDAO::borrar($id);
        header("Location: prestados.php");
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
        
        LibroDAO::mostrarPrestados();

    ?>

</body>
</html>