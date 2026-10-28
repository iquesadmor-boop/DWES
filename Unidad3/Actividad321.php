<?php

    $filas = 6;
    $columnas = 9;
    $matriz = [];

    for ($i = 0; $i <= $filas; $i++){
        for ($j = 0; $j <= $columnas; $j++){
            $matriz[$i][$j] = random_int(100, 999);
        }
    }

    print_r($matriz);

?>