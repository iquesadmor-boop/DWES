<?php

$pesoKg = 4.2;
$rolCliente = 'PREMIUM';
$montoCompra = 120.00;

$importeFinal = 0.00;

if ($rolCliente !== "VIP") {
    
    $tarifaBase = match (true) {
        $pesoKg <= 2 => 3.99,
        $pesoKg > 2 && $pesoKg <= 5 => 6.50,
        $pesoKg > 5 => 9.99
    };

    if ($rolCliente === "PREMIUM") {
        if ($montoCompra > 100.00) {
            $importeFinal = $montoCompra;
        } else {
            $importeFinal -= $tarifaBase * 0.50;
        }
    } else if ($rolCliente === "ESTANDAR") {
        $importeFinal = $importeFinal + $tarifaBase;
    }
} else {
    $importeFinal = $montoCompra;
}

echo  $importeFinal . " €";

?>
