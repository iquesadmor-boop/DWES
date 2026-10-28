<?php

    $tasas = [
        'USD' => 1.08,
        'GBP' => 0.86,
        'CHF' => 0.95,
        'CNY' => 7.80,
    ];

    $cantidad = $_POST["cantidad"];
    $moneda = $_POST["moneda"];

    if (str_contains($cantidad, ",")){
        $cantidad = str_replace(".", ",");
    }

    $precio = 0;

    if ($cantidad > 0){
        foreach ($tasas as $t => $p){
            if ($moneda === $t){
                $precio = $p;
            }
        }
    }

    $cantFinal = $cantidad * $precio;
    

    echo "<p>La cantidad en {$moneda} es = " . $cantFinal . $moneda;

?>