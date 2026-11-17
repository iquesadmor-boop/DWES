<!-- Ejercicio 1 -->
 <!-- Respuesta dentro del comentario
 ....
 ....
    A\ No mostrará nada, ya que estamos guardando cosas en la sesion pero antes de que imprimamos nada, la sesion se destruye por tanto la sesion no esta iniciada y sale 0;
    B\ No, este codigo la destrute en el servidor, pero previamente a esto deveriamos de vaciarla con un $_SESSION = []; y borrar la cookie.
 -->
<!-- Ejercicio 2 -->
<!-- 
  
  session_start();
  $precios = ['lapiz' => 0.50, 'cuaderno' => 2.10, 'mochila' => 18.90];

  if (isset($_POST['vaciar'])) { //Está pillando las ordenes por GET y aqui las hace por POST;
      //Deberiamos de limpiar la sesion y borrar la cookie antes de destruirla y redirigir.
      session_destroy();
      header('Location: carrito.php');
  }

  $producto = $_POST['add'] ?? ''; //Está pillando las ordenes por GET y aqui las hace por POST, como esta vacio el valor es "";
  if ($producto !== '') { //nunca entra aqui porque el valor es "";
      $_SESSION['carrito'][$producto] = ($_SESSION['carrito'][$producto] ?? 0) + 1; //Se está refiriendo a 2 sesiones a la vez y eso no se puede hacer 
  }

  echo '<h1>Papelería</h1>';
  $total = 0;
  foreach ($_SESSION['carrito'] as $nombre) { 
      $subtotal = $precios[$nombre] * $unidades;  //De donde salen las unidades? No salen de ningun sitio, se las inventa
      $total += $subtotal;
      echo "<p>$nombre x $unidades = $subtotal €</p>"; //Unidades no es una variable declarada
  }
  echo '<p>Total: ' . $total . ' €</p>';

setcookie('ultimo', $producto, time() - 3600, '/'); //Aqui está literalmente borrando la cookie
echo '<p>Último producto: ' . $_COOKIE['ultimo'] ?? '—' . '</p>'; //Se imprimirá - porque la cookie no existe, está borrada caducada en el tiempo

 -->


<!-- Ejercicio 3 -->

<?php
     $notas = [
        ['alumno' => 'Ana',   'nota' => 8],
        ['alumno' => 'Luis',  'nota' => 6],
        ['alumno' => 'Marta', 'nota' => 9],
    ];

    $formato = $_GET["formato"];

    if(trim($formato) == "" || $formato = null){
        http_response_code(400);
        json_encode(["error" => "Formato no válido"]);
    }

    if($formato == "csv"){
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="notas.csv"');
        header("Cache-Control: no-store", "X-Powered-By: no");
        foreach ($notas as $alumno => $nota) {
            print($alumno);
            print($nota);
        }
    } else if($formato == "json"){
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="notas.json"');
        header("Cache-Control: no-store", "X-Powered-By: no");
        foreach ($notas as $alumno => $nota) {
            print(json_encode($nota));
        }
    } else{
        http_response_code(400);
        json_encode(["error" => "Formato no válido"]);
    }

    header("Cache-Control: no-store", "X-Powered-By: no");

?>

 <!-- Ejercicio 4 -->
<!-- Crear el archivo adivina.php e incluir el siguiente código 
 al final del código php -->
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Adivina el número</title></head>
<body>

<?php
    session_set_cookie_params([
        'lifetime' => 0, // hasta cerrar el navegador
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('ADIVINA_SID');
    session_start();

    if(!isset($_SESSION["ADIVINA_SID"])){
        $numeroAleatorio = random_int(1, 100);
        $_SESSION['intentos'] = 0;
    }

    $numeroUsuario = $_POST["numero"];
    $_COOKIE["record"] = 0;
    setcookie('record', 0, [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    $mensaje = "";

    if((int)$numeroUsuario > 0 && (int)$numeroUsuario <= 100){
        $mensaje = "Error el numero no es un entero o no esta en el rango";
    } else {
        $_SESSION['intentos'] = $_SESSION['intentos'] + 1;
        if($numeroUsuario < $numeroAleatorio){
            $mensaje = "¡Demasiado bajo!";
        }
        if($numeroUsuario > $numeroAleatorio){
            $mensaje = "¡Demasiado alto!";
        }
        if($numeroUsuario = $numeroAleatorio){
            if($_SESSION["intentos"] < $_COOKIE["record"]){
                $_COOKIE["record"] = $_SESSION["intentos"];
            }
            $mensaje = "¡Has acertado en: " . $_SESSION['intentos'];
        }
    }

    if($_GET["reiniciar"]){
        header("Location: adivina.php");
        $_SESSION = []; 
                if (ini_get('session.use_cookies')) { 
                    $p = session_get_cookie_params();
                    setcookie(session_name(), '', [
                    'expires' => time() - 3600,
                    'path' => $p['path'],
                    'domain' => $p['domain'],
                    'secure' => $p['secure'],
                    'httponly' => $p['httponly'],
                    'samesite' => $p['samesite'],
                    ]); 
                }
            session_destroy(); 
            echo 'Sesión cerrada';
    }
    
?>
<h1>Adivina el número (1-100)</h1>

    <?php if ($mensaje !== ''): ?>
        <p><strong><?= $mensaje ?></strong></p>
    <?php endif; ?>

<p>Intentos: <?= (int) ($_SESSION['intentos'] ?? 0) ?></p>

    <?php if ($_COOKIE["record"] !== false): ?>
        <p>Tu récord: <?= $_COOKIE["record"] ?> intentos</p>
    <?php endif; ?>

<form method="post" action="adivina.php">
    <input type="number" name="numero" required>
    <input type="submit" value="Probar">
</form>

<p>
    <a href="adivina.php?reiniciar=1">Reiniciar</a>
</p>
</body>
</html>