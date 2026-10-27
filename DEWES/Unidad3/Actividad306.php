<?php

    $idUsuarioEntrada = "1050";
    $codigoAcceso = "01234";
    $estadoCuenta = "1";
    $idEsperado = 1050;
    $codigoEsperado = "01234";

    $validacion = false;

    if (((int)$idUsuarioEntrada == (int)$idEsperado) && ((int)$codigoAcceso === (int)$codigoEsperado) && ((int)$estadoCuenta === 1)){
        $validacion = true;
        echo "Puedes acceder, tu validación es {$validacion}";
    } else {
        $validacion = false;
        echo "Alguno de tus valores está mal";
    }


?>