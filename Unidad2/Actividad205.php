<?php

function limpiarNombre($nombreSucio){

    $minusculas = strtolower($nombreSucio);  //Lo pone todo en minusculas
    $nombreLimpio = ucwords($minusculas);  //Pone todas las letras del inicio en mayusculas

    return $nombreLimpio;

}

$nombre = "ivAn qUesADa MoriLLaS";

echo limpiarNombre($nombre);

?>