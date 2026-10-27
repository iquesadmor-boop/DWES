<?php

    $aleatorios = [];

    for($i = 0; $i <= 99; $i++){

        $aleatorios[$i] = random_int(0,100);

    };

    $media = array_sum($aleatorios) / count($aleatorios);

    echo "Max " . max($aleatorios) . " ";
    echo "Min " . min($aleatorios) . " ";
    echo "Media " . $media . " ";
?>