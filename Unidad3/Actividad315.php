<?php

    $base = 7;
    $exponente = 7;

    $i = 0;
    $resultado = 0;

    while ($i <= $exponente){
        $resultado += $base * $i;
        $i++;
    };

    echo $resultado . " ";

?>