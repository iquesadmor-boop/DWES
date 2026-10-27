<?php

    $productos = [
        'P001' => ['nombre' => 'Teclado', 'precio' => 24.90],
        'P002' => ['nombre' => 'Ratón',   'precio' => 12.50],
        'P003' => ['nombre' => 'Monitor', 'precio' => 149.99],
        'P004' => ['nombre' => 'Webcam',  'precio' => 39.00],
    ];

    $iva = 21;
    $unidad = $_POST["unidades"];
    $codigo = $_POST["codigo"];


    $nombre = "";
    $precioSinIva = 0;
    $precioConIva = 0;
    $precioTot = 0; 

    if ($unidad >= 1 && is_int($unidad)){

        foreach ($productos as $cod => $nombrYpreci){
            if ($codigo == $cod){
                $nombre = $nombrYpreci['nombre'];
                $precioSinIva = $nombrYpreci['precio'];
            }
        }
    }

    
    $ivaAplicable = "0." . $iva;
    $precioConIva = $precioSinIva + ($precioSinIva * $ivaAplicable);
    $precioConIva = number_format($precioConIva, 2);
    $precioTot = $precioConIva * $unidad;

    echo "<table>";
    echo "<tr>";
        echo "<th>Nombre<th>";
        echo "<th>Precio sin Iva<th>";
        echo "<th>Iva<th>";
        echo "<th>PrecioTotal<th>";
    echo "<tr>";

    echo "<tr>";
        echo "<th>{$nombre}<th>";
        echo "<th>{$precioSinIva}<th>";
        echo "<th>{$iva}<th>";
        echo "<th>{$precioTot}<th>";
    echo "<tr>";
    echo "</table>";


?>