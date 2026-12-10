<?php

    require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST["correo"];
        $contra = $_POST["contra"];

        if (trim($email) === '') {
            $errores[] = 'El correo no puede estar vacío.';
        }
    
        if (trim($contra) === '') {
            $errores[] = 'La contraseña no puede estar vacío.';
        }

        if(filter_var($email, FILTER_VALIDATE_EMAIL !== false)){
            if(empty($errores)){
                try {
                    $sql = "SELECT email FROM usuarios WHERE email = (:email) AND contra = (:contra)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([':email' => $email,
                                    'contra' => $contra]);
    
                    $filas = $stmt->fetchAll();
                    if($filas > 0){
                        header("Location: acceso.php");
                        exit;
                    } 
                } catch(PDOException $e){
                    $errores[] = "Error al conectar con la BD";
                }
            }
        } else {
            $errores[] = "El email no tiene un formato correcto";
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
    <h1>Iniciar Sesion</h1>

    <form action="login.php" method="post">
        <input type="text" id="correo" placeholder="Correo">
        <input type="password" id="contra" placeholder="Contraseña">
    
        <button type="submit"> Enviar </button>
    </form>
</body>
</html>