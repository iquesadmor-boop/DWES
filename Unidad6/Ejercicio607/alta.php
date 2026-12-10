<?php
    require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

    
    $nombre = $_POST["nombre"];
    $categoria = $_POST["categoría"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    if (trim($nombre) === '') {
        $errores[] = 'El nombre no puede estar vacío.';
    }

    if (trim($categoria) === '') {
        $errores[] = 'La categoría no puede estar vacía.';
    }

    $precioV = filter_var($precio, FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => 0.01]
    ]);
    if ($precioV === false) {
        $errores[] = 'El precio debe ser un número válido mayor o igual a 0,01.';
    }

    $stockV = filter_var($stock, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ]);
    if ($stockV === false) {
        $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
    }

    if (empty($errores)) {
        try {
            $sql = "INSERT INTO productos (nombre, categoria, precio, stock) 
                    VALUES (:nombre, :categoria, :precio, :stock)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre'    => $nombre,
                ':categoria' => $categoria,
                ':precio'    => $precio,
                ':stock'     => $stock
            ]);

            $id = $pdo->lastInsertId();
            $filas = $stmt->rowCount();
            $mensaje = "Producto insertado. ID asignado: $id | Filas insertadas: $filas";

        } catch (PDOException $e) {
            $errores[] = "Error al guardar en la base de datos: " . $e->getMessage();
        }
    }

?>