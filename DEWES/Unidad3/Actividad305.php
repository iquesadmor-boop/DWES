<?php

    $reputacion = random_int(0,100);
    $mfaActivo = true;
    $suspendido = false;


    $permiso = match (true) {
        $suspendido => 'ACCESO_BLOQUEADO',

        ($reputacion >= 80 && $mfaActivo) => 'PUBLICACION_DIRECTA',

        (($reputacion >= 50 && $reputacion <= 79) || ($reputacion >=80 && $mfaActivo)) => "PUBLICACION_CON_REVISION",

        $reputacion < 50 => 'SOLO_LECTURA'

    };

    echo $reputacion;
    echo $suspendido;
    echo $mfaActivo;
?>