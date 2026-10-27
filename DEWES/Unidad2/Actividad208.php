<?php

function formatearTecnologias($listaString) {
    $palabras = explode(",", $listaString);

    $arrayProcesado = array_map(function($palabra) {
        $palabraLimpia = trim($palabra);
        $palabraMayuscula = strtoupper($palabraLimpia);
        return $palabraMayuscula;
    }, $palabras);

    $resultadoFinal = implode(" - ", $arrayProcesado);

    return $resultadoFinal;
}

$lista = "php, javascript, html, css, sql";
echo formatearTecnologias($lista);
?>