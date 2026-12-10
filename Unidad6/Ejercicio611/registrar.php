<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Registrar Usuario</h1>
    
    <form action="registrar.php" method="post">
        <input type="text" name="nombre" id="nombre" placeholder="nombre"> <br>
        <input type="correo" name="correo" id="correo" placeholder="correo"> <br>
        <input type="password" name="contraseña" id="contraseña" placeholder="contraseña"> <br>

        <input type="submit"></button>
    </form>

    <?php

        require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

        $nombre = $_POST["nombre"];
        $email = $_POST["correo"];
        $contra = $_POST["contraseña"];

        if (trim($nombre) === '') {
            $errores[] = 'El nombre no puede estar vacío.';
        }

        if (trim($email) === '') {
            $errores[] = 'El correo no puede estar vacío.';
        }

        if (trim($contra) === '') {
            $errores[] = 'La contraseña no puede estar vacío.';
        }

        if(empty($errores)){
            try{
                $sql = "INSERT INTO usuarios (nombre, email, contra) 
                    VALUES (:nombre, :email, :contra)";
                
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ':nombre'    => $nombre,
                    ':email' => $email,
                    ':contra'    => $contra
                ]);

                
            } catch(PDOException $e){
                $errores[] = "Error al guardar en la base de datos " . $e->getMessage();
            }
        }

    ?>
    
</body>
</html>