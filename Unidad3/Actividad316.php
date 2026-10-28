<?php

    $base = 7;
    $exponente = 7;

    $i = 0;
    $resultado = 0;

    do{
        $resultado += $base * $i;
        $i++;
    } while ($i <= $exponente);

    echo $resultado . " ";

?>