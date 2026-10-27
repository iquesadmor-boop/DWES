<?php

    $tipoColectivo = 'JUBILADO';
    $diasAnticipacion = 15;
    $precioBase = 45.00;


    $descuento = match ($tipoColectivo) {
        'INFANTIL' => 0.5,
        'JUBILADO' => 0.4,
        'ESTUDIANTE' => 0.2,
        default => 0
    };

    if($diasAnticipacion > 10){
        $precioBase = $precioBase - ($precioBase * 0.05);
    }

    $precioFinal = $precioBase - ($precioBase * $descuento);

    echo "El precio de tu perfil es de " . $precioFinal . "€"

?>