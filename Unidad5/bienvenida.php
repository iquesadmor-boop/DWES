<?php

if(isset($_COOKIE["visitante"])){ //Comprobamos que la cookie existe
    echo "Bienvenido de nuevo " . htmlspecialchars($_COOKIE["visitante"]); //Cogemos el valor de la cookie
} else {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])) {
    $nombre = $_POST["nombre"];

    setcookie("visitante", $nombre, [
        'expires' => time() + 60 * 60 * 24 * 7,
        'path' => '/'
    ]);

    header('Location: bienvenida.php', true,303);
    exit; //Para que el servidor no haste recursos con el resto de la pagina porque nos va a sacar de ahi.
}
}


?>