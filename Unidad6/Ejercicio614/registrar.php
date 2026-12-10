<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = $_POST["nombre"];
            $email = $_POST["correo"];
            $contra = $_POST["contraseña"];
            $contra2 = $_POST["contraseña2"];
    
            if (trim($nombre) === '') {
                $errores[] = 'El nombre no puede estar vacío.';
            }
    
            if (trim($email) === '') {
                $errores[] = 'El correo no puede estar vacío.';
            }
    
            if (trim($contra) === '') {
                $errores[] = 'La contraseña no puede estar vacío.';
            }

            if (trim($contra2) === '') {
                $errores[] = 'La contraseña no puede estar vacío.';
            }
    
            if(empty($errores)){
                try{
                    $sql = "SELECT email FROM usuarios WHERE email = (:email)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([':email' => $email]);
    
                    if($stmt->rowCount() == 0){
                        $sql = "INSERT INTO usuarios (nombre, email, contra) 
                            VALUES (:nombre, :email, :contra)";
                        
                        $stmt = $pdo->prepare($sql);
                        $regexContra = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

                        if(trim($contra) === trim($contra2)){

                            if(filter_var($email, FILTER_VALIDATE_EMAIL !== false)){
                                if (preg_match($regexContra, $contra)){
                                    $contraEncript = password_hash($contra, PASSWORD_DEFAULT);
                
                                    $stmt->execute([
                                        ':nombre'    => $nombre,
                                        ':email' => $email,
                                        ':contra'    => $contraEncript
                                    ]);
                                } else {
                                    $errores = "La contraseña es insegura";
                                }
                            } else {
                                $errores = "El correo no es valido";
                            }
                        }
                    }
                } catch(PDOException $e){
                    $errores[] = "Error al guardar en la base de datos " . $e->getMessage();
                }
            }
            
        }

    ?>
    <h1>Registrar Usuario</h1>
    
    <form action="registrar.php" method="post" novalidate>
        <input type="text" name="nombre" id="nombre" placeholder="nombre"> <br>
        <input type="correo" name="correo" id="correo" placeholder="correo"> <br>
        <input type="password" name="contraseña" id="contraseña" placeholder="contraseña"> <br>
        <input type="password" name="contraseña2" id="contraseña2" placeholder="Repetir contraseña "> <br>

        <input type="submit"></button>
    </form>

    <?php 
    
    if(!empty($errores)){
        foreach ($errores as $error) {
            echo $error . "</br>";
        }
    } else {
        echo "Registrado correctamente";
    }
    
    ?>
    
</body>
</html>