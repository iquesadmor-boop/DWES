<?php
$correo = "usuario.desarrollador@empresa.com";

function sacarUsuario(){
    global $correo;
    $usuario = strstr($correo, '.', true); //Esto coge texto hacia atrás a partir del . sin el true lo coge hasta el final

    echo "El usuario es " . $usuario;

    $inicio = strpos($correo, ".") + 1; //Esto busca una posicion dentro del texto,
    $fin = strpos($correo, "@"); 
    $letras = $fin - $inicio;

    echo "      El dominio es " . substr($correo, $inicio, $letras); //Ponemos el texto y el desde y hasta donde queremos pillar




}

sacarUsuario();
?>