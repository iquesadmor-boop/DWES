<?php

    $base = 7;
    $exponente = 7;
    $resultado = 0;

    for ($i = 0; $i <= $exponente; $i++){
        $resultado += $base * $i;
    };

    echo $resultado . " ";

?>