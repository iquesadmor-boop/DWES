<?php

 
if (isset($_POST['olvidar'])) {
    setcookie('visitante', '', time() - 3600, '/');
    header('Location: bienvenida.php'); 
    exit; //Si no hago el exist sigue para abajo.
}

if (isset($_POST['nombre'])) {
    $nombre = trim($_POST['nombre']);
    
    if ($nombre !== '') {
        $caduca = time() + 7 * 24 * 3600;  
        setcookie('visitante', $nombre, $caduca, '/');
        header('Location: bienvenida.php'); 
        exit;
    }
}

if (isset($_COOKIE['visitante'])) {
    $visitante = $_COOKIE['visitante'];
    echo "<h1>Visitante: {$visitante}</h1>";
} else {
    include '5.2cookies.html';
}



?>